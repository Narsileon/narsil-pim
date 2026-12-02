<?php

declare(strict_types=1);

namespace Narsil\Pim\Services;

#region USE

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Contracts\Resources\EntityContentResource;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class ContentResolver
{
    #region PUBLIC METHODS

    /**
     * @param mixed $references
     *
     * @return Builder
     */
    public function collection(mixed $references): Builder
    {
        return $this->published()->whereIn(Entity::TABLE_ID, $this->ids($references, Table::TABLE));
    }

    /**
     * @param EntityRevision $revision
     *
     * @return array
     */
    public function content(EntityRevision $revision): array
    {
        return app(EntityContentResource::class, ['resource' => $revision])->toArray(request());
    }

    /**
     * @param mixed $references
     *
     * @return Collection
     */
    public function entities(mixed $references): Collection
    {
        $ids = $this->ids($references, Entity::TABLE);
        $entities = $this->published()->whereKey($ids)->get()->keyBy(Entity::ID);

        return Collection::make($ids)->map(function (string $id) use ($entities): ?Entity
        {
            return $entities->get($id);
        })->filter()->values();
    }

    /**
     * @return Builder
     */
    public function published(): Builder
    {
        return Entity::query()->with([
            Entity::RELATION_PUBLISHED_REVISION . '.' . EntityRevision::RELATION_NODES . '.' . EntityNode::RELATION_ELEMENT . '.' . AbstractFormElement::RELATION_BASE,
        ])->whereHas(Entity::RELATION_PUBLISHED_REVISION, function (Builder $query): void
        {
            $query->where(EntityRevision::REVISION, '>', 0)->where(function (Builder $query): void
            {
                $query->whereNull(EntityRevision::PUBLISHED_FROM)->orWhere(EntityRevision::PUBLISHED_FROM, '<=', now());
            })->where(function (Builder $query): void
            {
                $query->whereNull(EntityRevision::PUBLISHED_TO)->orWhere(EntityRevision::PUBLISHED_TO, '>', now());
            });
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param mixed $references
     * @param string $table
     *
     * @return array
     */
    private function ids(mixed $references, string $table): array
    {
        $ids = [];

        foreach (Arr::wrap($references) as $reference)
        {
            if (is_string($reference) && preg_match('/^' . preg_quote($table, '/') . '-([1-9][0-9]*)$/D', $reference, $matches))
            {
                $ids[] = $matches[1];
            }
        }

        return $ids;
    }

    #endregion
}
