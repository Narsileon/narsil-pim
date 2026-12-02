<?php

declare(strict_types=1);

namespace Narsil\Pim\Observers;

#region USE

use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

class AttributeGroupElementObserver
{
    #region PUBLIC METHODS

    /**
     * @param AttributeGroupElement $model
     *
     * @return void
     */
    public function saving(AttributeGroupElement $model): void
    {
        match ($model->{AttributeGroupElement::BASE_TYPE})
        {
            AttributeGroup::TABLE => $model->{AttributeGroupElement::ATTRIBUTE_GROUP_ID} = $model->{AttributeGroupElement::BASE_ID},
            Attribute::TABLE => $model->{AttributeGroupElement::ATTRIBUTE_ID} = $model->{AttributeGroupElement::BASE_ID},
            default => null,
        };
    }

    #endregion
}
