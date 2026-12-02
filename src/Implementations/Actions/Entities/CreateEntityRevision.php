<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Entities;

#region USE

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Narsil\Base\Implementations\Action;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Actions\Entities\CreateEntityRevision as Contract;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\Entities\EntityService;

#endregion

class CreateEntityRevision extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Entity $entity, Table $pimTable, array $attributes): EntityRevision
    {
        return DB::transaction(function () use ($entity, $pimTable, $attributes): EntityRevision
        {
            $locked = Entity::query()
                ->lockForUpdate()
                ->findOrFail($entity->getKey());

            if ($locked->revisions()->exists())
            {
                throw ValidationException::withMessages([EntityRevision::ENTITY_ID => 'This entity already has content.']);
            }

            Validator::make($attributes, [
                EntityRevision::TITLE => [FormRule::REQUIRED],
                EntityRevision::CONTENT => [FormRule::SOMETIMES, FormRule::LIST],
            ])->validate();

            $draft = $locked
                ->revisions()
                ->create([
                    EntityRevision::REVISION => -1,
                    EntityRevision::TABLE_ID => $pimTable->getKey(),
                    EntityRevision::TITLE => $attributes[EntityRevision::TITLE],
                ]);
            $locked->update([Entity::DRAFT_REVISION_UUID => $draft->getKey()]);
            $entity = app(EntityService::class)
                ->save($locked, [...$attributes, EntityRevision::CONTENT => $attributes[EntityRevision::CONTENT] ?? []]);
            $entity->refresh();

            return $entity;
        });
    }

    #endregion
}
