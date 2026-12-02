<?php

declare(strict_types=1);

namespace Narsil\Pim\Services\Entities;

#region USE

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetImageService;
use Narsil\Base\Services\RevisionService;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Actions\Entities\CreateEntityRevision;
use Narsil\Pim\Contracts\Actions\Entities\SyncEntityNodes;
use Narsil\Pim\Contracts\Resources\EntityContentResource;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityNodeRelation;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntityService
{
    #region PUBLIC METHODS

    /**
     * @param Table $pimTable
     * @param array $attributes
     *
     * @return Entity
     */
    public function create(Table $pimTable, array $attributes): Entity
    {
        return DB::transaction(function () use ($pimTable, $attributes): Entity
        {
            $entity = Entity::query()->create([Entity::TABLE_ID => $pimTable->getKey()]);
            app(CreateEntityRevision::class)->run($entity, $pimTable, $attributes);

            return $entity->refresh();
        });
    }

    /**
     * @param Entity $entity
     *
     * @return EntityRevision
     */
    public function draft(Entity $entity): EntityRevision
    {
        return DB::transaction(function () use ($entity)
        {
            $locked = Entity::query()
                ->lockForUpdate()
                ->findOrFail($entity->getKey());
            $draft = $locked->{Entity::RELATION_DRAFT};

            if (!$draft)
            {
                $source = $locked->revision();
                abort_unless($source, 404);
                $draft = $source->snapshot();
                $locked->update([Entity::DRAFT_REVISION_UUID => $draft->getKey()]);
            }

            $entity->refresh();
            $entity->setRelation(Entity::RELATION_DRAFT, $draft);

            return $draft;
        });
    }

    /**
     * @param Entity $entity
     * @param string|null $revisionUuid
     *
     * @return Entity
     */
    public function publish(Entity $entity, ?string $revisionUuid = null): Entity
    {
        return DB::transaction(function () use ($entity, $revisionUuid)
        {
            $locked = Entity::query()
                ->lockForUpdate()
                ->findOrFail($entity->getKey());
            $revisions = $locked
                ->revisions()
                ->where(EntityRevision::REVISION, '>', 0);

            if ($revisionUuid)
            {
                $revisions->whereKey($revisionUuid);
            }

            $revision = $revisions->firstOrFail();

            Validator::make($revision->only(EntityRevision::PUBLISHED_TO), [
                EntityRevision::PUBLISHED_TO => [FormRule::NULLABLE, FormRule::after('now')],
            ])->validate();

            $locked->update([Entity::PUBLISHED_REVISION_UUID => $revision->getKey()]);
            $revision->update([EntityRevision::PUBLISHED_FROM => null]);

            return $entity->refresh();
        });
    }

    /**
     * @param Entity $entity
     *
     * @return Entity
     */
    public function replicate(Entity $entity): Entity
    {
        return DB::transaction(function () use ($entity): Entity
        {
            $source = $entity->revision();
            abort_unless($source, 404);
            $copy = $this->create($entity->table()->firstOrFail(), [
                EntityRevision::TITLE => $source->getTranslations(EntityRevision::TITLE),
                EntityRevision::CONTENT => app(EntityContentResource::class, ['resource' => $source])
                    ->toArray(request()),
            ]);

            return $copy->refresh();
        });
    }

    /**
     * @param Entity $entity
     * @param string $revisionUuid
     *
     * @return EntityRevision
     */
    public function restore(Entity $entity, string $revisionUuid): EntityRevision
    {
        return DB::transaction(function () use ($entity, $revisionUuid)
        {
            $locked = Entity::query()
                ->lockForUpdate()
                ->findOrFail($entity->getKey());
            $source = $locked
                ->revisions()
                ->where(EntityRevision::REVISION, '>', 0)
                ->findOrFail($revisionUuid);
            $locked
                ->revisions()
                ->where(EntityRevision::REVISION, -1)
                ->delete();
            $draft = $source->snapshot();
            $locked->update([Entity::DRAFT_REVISION_UUID => $draft->getKey()]);

            return $draft;
        });
    }

    /**
     * @param Entity $entity
     * @param array $attributes
     *
     * @return EntityRevision
     */
    public function save(Entity $entity, array $attributes = []): EntityRevision
    {
        return DB::transaction(function () use ($entity, $attributes)
        {
            $locked = Entity::query()
                ->lockForUpdate()
                ->findOrFail($entity->getKey());
            $draft = $this->draft($locked);

            $draft->fill($this->getSettings($attributes));

            if (Arr::has($attributes, EntityRevision::CONTENT))
            {
                $draft
                    ->nodes()
                    ->delete();
                app(SyncEntityNodes::class)->run($draft, $attributes[EntityRevision::CONTENT]);
                $this->saveImageCrops($draft, $attributes['image_crops'] ?? []);
            }

            if ($draft->{EntityRevision::PUBLISHED_FROM} && $draft->{EntityRevision::PUBLISHED_TO})
            {
                Validator::make($draft->only([EntityRevision::PUBLISHED_FROM, EntityRevision::PUBLISHED_TO]), [
                    EntityRevision::PUBLISHED_TO => [FormRule::after(EntityRevision::PUBLISHED_FROM)],
                ])->validate();
            }

            app(RevisionService::class)->save($locked->revisions(), $draft);
            $locked->update([Entity::DRAFT_REVISION_UUID => null]);
            $this->prune($locked);

            return $draft->refresh();
        });
    }

    /**
     * @return void
     */
    public function scheduled(): void
    {
        $this->publishScheduledEntities();
        $this->unpublishExpiredEntities();
    }

    /**
     * @param Entity $entity
     *
     * @return Entity
     */
    public function unpublish(Entity $entity): Entity
    {
        return DB::transaction(function () use ($entity)
        {
            $entity->update([Entity::PUBLISHED_REVISION_UUID => null]);

            return $entity->refresh();
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array $attributes
     *
     * @return array
     */
    private function getSettings(array $attributes): array
    {
        $settings = Arr::only($attributes, [...EntityRevision::SETTINGS, EntityRevision::PUBLISHED_FROM, EntityRevision::PUBLISHED_TO]);

        return $settings;
    }

    /**
     * @param Entity $entity
     *
     * @return void
     */
    private function prune(Entity $entity): void
    {
        $protectedIds = $entity
            ->revisions()
            ->whereNotNull(EntityRevision::PUBLISHED_FROM)
            ->pluck(EntityRevision::UUID)
            ->all();
        $protectedIds[] = $entity->{Entity::PUBLISHED_REVISION_UUID};

        app(RevisionService::class)->prune($entity->revisions(), $protectedIds);
    }

    /**
     * @return void
     */
    private function publishScheduledEntities(): void
    {
        $entityIds = EntityRevision::query()
            ->where(EntityRevision::REVISION, '>', 0)
            ->whereNotNull(EntityRevision::PUBLISHED_FROM)
            ->where(EntityRevision::PUBLISHED_FROM, '<=', now())
            ->distinct()
            ->pluck(EntityRevision::ENTITY_ID);

        foreach ($entityIds as $entityId)
        {
            $entity = Entity::query()
                ->findOrFail($entityId);
            $due = $entity
                ->revisions()
                ->where(EntityRevision::REVISION, '>', 0)
                ->whereNotNull(EntityRevision::PUBLISHED_FROM)
                ->where(EntityRevision::PUBLISHED_FROM, '<=', now())
                ->get();
            $eligible = $due->first(function (EntityRevision $revision): bool
            {
                return !$revision->{EntityRevision::PUBLISHED_TO} || $revision->{EntityRevision::PUBLISHED_TO}->isFuture();
            });

            if ($eligible)
            {
                $this->publish($entity, $eligible->getKey());
            }

            EntityRevision::query()
                ->whereIn(EntityRevision::UUID, $due->modelKeys())
                ->update([EntityRevision::PUBLISHED_FROM => null]);
        }
    }

    /**
     * @param EntityRevision $entity
     * @param array $crops
     *
     * @return void
     */
    private function saveImageCrops(EntityRevision $entity, array $crops): void
    {
        foreach ($entity->nodes()->with(EntityNode::RELATION_RELATIONS)->get() as $node)
        {
            $encoded = Arr::get($crops, $node->{EntityNode::PATH});

            if (!is_string($encoded) || $encoded === '')
            {
                continue;
            }

            $values = json_decode($encoded, true);

            if (!is_array($values))
            {
                throw ValidationException::withMessages(['image_crops' => 'Invalid image crop.']);
            }

            foreach ($node->{EntityNode::RELATION_RELATIONS} as $relation)
            {
                $entry = $values[$relation->{EntityNodeRelation::LANGUAGE}] ?? null;

                if ($relation->{EntityNodeRelation::TARGET_TYPE} !== Asset::TABLE ||
                    !is_array($entry) ||
                    ($entry['asset'] ?? null) !== Asset::TABLE . '-' . $relation->{EntityNodeRelation::TARGET_ID})
                {
                    continue;
                }

                $validated = Validator::make($entry, [
                    'crop' => [FormRule::REQUIRED, FormRule::array(['x', 'y', 'width', 'height'])],
                    'crop.x' => [FormRule::REQUIRED, FormRule::NUMERIC, FormRule::between(0, 1)],
                    'crop.y' => [FormRule::REQUIRED, FormRule::NUMERIC, FormRule::between(0, 1)],
                    'crop.width' => [FormRule::REQUIRED, FormRule::NUMERIC, FormRule::greaterThan(0), FormRule::max(1)],
                    'crop.height' => [FormRule::REQUIRED, FormRule::NUMERIC, FormRule::greaterThan(0), FormRule::max(1)],
                ])->validate();
                $crop = $validated['crop'];

                if ($crop['x'] + $crop['width'] > 1 || $crop['y'] + $crop['height'] > 1)
                {
                    throw ValidationException::withMessages(['image_crops' => 'The crop must fit within the image.']);
                }

                $asset = Asset::query()->findOrFail($relation->{EntityNodeRelation::TARGET_ID});

                if (!AssetImageService::supports($asset->{Asset::PATH}))
                {
                    throw ValidationException::withMessages(['image_crops' => 'This image format cannot be cropped.']);
                }

                $node->setTranslation(EntityNode::VALUE, $relation->{EntityNodeRelation::LANGUAGE}, [
                    'asset' => $entry['asset'],
                    'crop' => $crop,
                ]);
                $node->save();
            }
        }
    }

    /**
     * @return void
     */
    private function unpublishExpiredEntities(): void
    {
        $entities = Entity::query()
            ->whereHas(Entity::RELATION_PUBLISHED_REVISION, function (Builder $query): void
            {
                $query
                    ->whereNotNull(EntityRevision::PUBLISHED_TO)
                    ->where(EntityRevision::PUBLISHED_TO, '<=', now());
            })->get();

        foreach ($entities as $entity)
        {
            $this->unpublish($entity);
        }
    }

    #endregion
}
