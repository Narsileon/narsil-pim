<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\AttributeGroups;

#region USE

use Narsil\Base\Implementations\Action;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\AttributeGroups\ReplicateAttributeGroup as Contract;
use Narsil\Pim\Contracts\Actions\AttributeGroups\SyncAttributeGroupElements;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

class ReplicateAttributeGroup extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(AttributeGroup $attributeGroup): AttributeGroup
    {
        $replicated = $attributeGroup->replicate();

        $replicated
            ->fill([
                AttributeGroup::HANDLE => DatabaseService::generateUniqueValue($replicated, AttributeGroup::HANDLE, $attributeGroup->{AttributeGroup::HANDLE}),
            ])
            ->save();

        $elements = $attributeGroup->elements()->get()->toArray();

        app(SyncAttributeGroupElements::class)
            ->run($replicated, $elements);

        return $replicated;
    }

    #endregion
}
