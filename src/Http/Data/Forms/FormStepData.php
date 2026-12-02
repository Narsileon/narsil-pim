<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Data\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\FormStepData as BaseFormStepData;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Collections\TableTabElement;

#endregion

class FormStepData extends BaseFormStepData
{
    #region PUBLIC METHODS

    /**
     * @param TableTab $tableTab
     *
     * @return FormStepData
     */
    public static function fromElement(TableTab $tableTab): FormStepData
    {
        return new FormStepData(
            id: $tableTab->{TableTab::HANDLE},
            label: $tableTab->{TableTab::LABEL},
            elements: $tableTab->{TableTab::RELATION_ELEMENTS}->map(function ($element)
            {
                if ($element->{TableTabElement::BASE_TYPE} === Attribute::TABLE)
                {
                    return FieldData::fromElement($element);
                }
                else
                {
                    return FieldsetData::fromElement($element);
                }
            })->all(),
        );
    }

    #endregion
}
