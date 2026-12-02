<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\AttributeGroups;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

interface SyncAttributeGroupElements extends Action
{
    #region PUBLIC METHODS

    /**
     * @param AttributeGroup $attributeGroup
     * @param array $elements
     *
     * @return AttributeGroup
     */
    public function run(AttributeGroup $attributeGroup, array $elements): AttributeGroup;

    #endregion
}
