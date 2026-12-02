<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Entities;

#region USE

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\Entities\ReplicateEntityRevision as Contract;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityNodeRelation;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

class ReplicateEntityRevision extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(EntityRevision $entity): EntityRevision
    {
        return DB::transaction(function () use ($entity): EntityRevision
        {
            $replicated = $entity->replicate([
                EntityRevision::PUBLISHED_FROM,
                EntityRevision::PUBLISHED_TO,
            ]);

            $replicated->{EntityRevision::REVISION} = -1;
            $replicated->save();

            $this->replicateNodes($entity, $replicated);

            return $replicated;
        });
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param EntityRevision $entity
     * @param EntityRevision $replicated
     *
     * @return void
     */
    private function replicateNodes(EntityRevision $entity, EntityRevision $replicated): void
    {
        $nodes = $entity->nodes()
            ->with(EntityNode::RELATION_RELATIONS)
            ->get();

        $nodeUuids = [];

        foreach ($nodes as $node)
        {
            $nodeUuids[$node->getKey()] = (string) Str::uuid7();
        }

        foreach ($nodes as $node)
        {
            $copy = $node->replicate();
            $copy->{EntityNode::UUID} = $nodeUuids[$node->getKey()];
            $copy->{EntityNode::OWNER_UUID} = $replicated->getKey();
            $copy->{EntityNode::PARENT_UUID} = null;
            $copy->saveQuietly();
        }

        foreach ($nodes as $node)
        {
            EntityNode::query()
                ->whereKey($nodeUuids[$node->getKey()])
                ->update([
                    EntityNode::PARENT_UUID => $nodeUuids[$node->{EntityNode::PARENT_UUID}] ?? null,
                ]);

            $this->replicateRelations($node, $replicated, $nodeUuids);
        }
    }

    /**
     * @param EntityNode $node
     * @param EntityRevision $replicated
     * @param array<string,string> $nodeUuids
     *
     * @return void
     */
    private function replicateRelations(EntityNode $node, EntityRevision $replicated, array $nodeUuids): void
    {
        foreach ($node->{EntityNode::RELATION_RELATIONS} as $relation)
        {
            $copy = $relation->replicate();
            $copy->{EntityNodeRelation::OWNER_UUID} = $replicated->getKey();
            $copy->{EntityNodeRelation::OWNER_NODE_UUID} = $nodeUuids[$node->getKey()];
            $copy->save();
        }
    }

    #endregion
}
