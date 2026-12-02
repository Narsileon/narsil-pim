<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\AttributeGroups;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

interface ReplicateAttributeGroup extends Action
{
    #region PUBLIC METHODS

    /**
     * @param AttributeGroup $attributeGroup
     *
     * @return AttributeGroup
     */
    public function run(AttributeGroup $attributeGroup): AttributeGroup;

    #endregion
}
