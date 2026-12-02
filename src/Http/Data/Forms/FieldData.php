<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Data\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\ConditionData;
use Narsil\Base\Http\Data\Forms\FieldData as BaseFieldData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Models\Forms\AbstractFormCondition;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Base\Narsil;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeOption;

#endregion

class FieldData extends BaseFieldData
{
    #region PUBLIC METHODS

    /**
     * @param AbstractFormElement $element
     *
     * @return FieldData
     */
    public static function fromElement(AbstractFormElement $element): FieldData
    {
        $base = $element->{AbstractFormElement::RELATION_BASE};

        $input = app(Narsil::class)->fields()[$base->{Attribute::TYPE}] ?? TextInputData::class;

        $inputData = new $input();

        foreach ((array) $base->{Attribute::SETTINGS} as $key => $value)
        {
            $inputData->set($key, $value);
        }

        $options = $base->{Attribute::RELATION_OPTIONS}->map(function (AttributeOption $option)
        {
            return new OptionData(
                label: $option->getTranslations(AttributeOption::LABEL),
                value: $option->{AttributeOption::VALUE},
            );
        })->all();

        return new FieldData(
            id: $element->{AbstractFormElement::HANDLE} ?? $base->{Attribute::HANDLE},
            label: $element->{AbstractFormElement::LABEL} ?? $base->{Attribute::LABEL},
            description: $element->{AbstractFormElement::DESCRIPTION} ?? $base->{Attribute::DESCRIPTION},
            required: $element->{AbstractFormElement::REQUIRED},
            translatable: $element->{AbstractFormElement::TRANSLATABLE},
            width: $element->{AbstractFormElement::WIDTH},
            conditions: $element->{AbstractFormElement::RELATION_CONDITIONS}->map(function ($condition)
            {
                return new ConditionData(
                    handle: $condition->{AbstractFormCondition::HANDLE},
                    operator: $condition->{AbstractFormCondition::OPERATOR},
                    value: $condition->{AbstractFormCondition::VALUE},
                );
            })->toArray(),
            input: $inputData
                ->options($options),
        );
    }

    #endregion
}
