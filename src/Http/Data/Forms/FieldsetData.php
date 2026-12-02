<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Data\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\ConditionData;
use Narsil\Base\Http\Data\Forms\FieldsetData as BaseFieldsetData;
use Narsil\Base\Models\Forms\AbstractFormCondition;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

/**
 * @property boolean $collapsible
 * @property boolean $virtual
 */
class FieldsetData extends BaseFieldsetData
{
    #region PUBLIC METHODS

    /**
     * @param AbstractFormElement $element
     *
     * @return FieldsetData
     */
    public static function fromElement(AbstractFormElement $element): FieldsetData
    {
        $base = $element->{AbstractFormElement::RELATION_BASE};

        return new FieldsetData(
            description: $element->{AbstractFormElement::DESCRIPTION} ?? $base->{AttributeGroup::DESCRIPTION},
            id: $element->{AbstractFormElement::HANDLE} ?? $base->{AttributeGroup::HANDLE},
            label: $element->{AbstractFormElement::LABEL} ?? $base->{AttributeGroup::LABEL},
            conditions: $element->{AbstractFormElement::RELATION_CONDITIONS}->map(function ($condition)
            {
                return new ConditionData(
                    handle: $condition->{AbstractFormCondition::HANDLE},
                    operator: $condition->{AbstractFormCondition::OPERATOR},
                    value: $condition->{AbstractFormCondition::VALUE},
                );
            })->toArray(),
            elements: $base->{AttributeGroup::RELATION_ELEMENTS}->map(function ($element)
            {
                if ($element->{AttributeGroupElement::BASE_TYPE} === Attribute::TABLE)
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
