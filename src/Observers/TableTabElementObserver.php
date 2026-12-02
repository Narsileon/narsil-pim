<?php

declare(strict_types=1);

namespace Narsil\Pim\Observers;

#region USE

use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\TableTabElement;

#endregion

class TableTabElementObserver
{
    #region PUBLIC METHODS

    /**
     * @param TableTabElement $model
     *
     * @return void
     */
    public function saving(TableTabElement $model): void
    {
        match ($model->{TableTabElement::BASE_TYPE})
        {
            AttributeGroup::TABLE => $model->{TableTabElement::ATTRIBUTE_GROUP_ID} = $model->{TableTabElement::BASE_ID},
            Attribute::TABLE => $model->{TableTabElement::ATTRIBUTE_ID} = $model->{TableTabElement::BASE_ID},
            default => null,
        };
    }

    #endregion
}
