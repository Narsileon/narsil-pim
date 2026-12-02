<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\RelationsInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SwitchInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Services\ModelService;
use Narsil\Base\Services\RouteService;
use Narsil\Pim\Contracts\Forms\AttributeGroupElementForm;
use Narsil\Pim\Contracts\Forms\AttributeGroupForm as Contract;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

class AttributeGroupForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model);

        $this->routes(RouteService::getNames(AttributeGroup::TABLE));
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return OptionData[]
     */
    protected static function getAttributeGroupOptions(): array
    {
        return AttributeGroup::query()
            ->orderBy(AttributeGroup::LABEL)
            ->get()
            ->map(function (AttributeGroup $attributeGroup)
            {
                $option = new OptionData(
                    label: $attributeGroup->getTranslations(AttributeGroup::LABEL),
                    value: $attributeGroup->{AttributeGroup::HANDLE},
                )
                    ->icon($attributeGroup->{AttributeGroup::ATTRIBUTE_ICON})
                    ->id($attributeGroup->{AttributeGroup::ID})
                    ->identifier($attributeGroup->{AttributeGroup::ATTRIBUTE_IDENTIFIER});

                return $option;
            })
            ->toArray();
    }

    /**
     * @return OptionData[]
     */
    protected static function getAttributeOptions(): array
    {
        return Attribute::query()
            ->orderBy(Attribute::LABEL)
            ->get()
            ->map(function (Attribute $attribute)
            {

                $option = new OptionData(
                    label: $attribute->getTranslations(Attribute::LABEL),
                    value: $attribute->{Attribute::HANDLE},
                )
                    ->icon($attribute->{Attribute::ATTRIBUTE_ICON})
                    ->id($attribute->{Attribute::ID})
                    ->identifier($attribute->{Attribute::ATTRIBUTE_IDENTIFIER});

                return $option;
            })
            ->toArray();
    }

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        $attributeGroupOptions = static::getAttributeGroupOptions();
        $attributeOptions = static::getAttributeOptions();

        return [
            new FormStepData(
                label: trans('narsil::ui.definition'),
                elements: [
                    new FieldData(
                        id: AttributeGroup::HANDLE,
                        description: ModelService::getAttributeDescription(AttributeGroup::TABLE, AttributeGroup::HANDLE),
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroup::LABEL,
                        description: ModelService::getAttributeDescription(AttributeGroup::TABLE, AttributeGroup::LABEL),
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroup::COLLAPSIBLE,
                        width: 50,
                        input: new SwitchInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroup::VIRTUAL,
                        width: 50,
                        input: new SwitchInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroup::RELATION_ELEMENTS,
                        input: new RelationsInputData()
                            ->set('form', app(AttributeGroupElementForm::class))
                            ->addOption(
                                identifier: AttributeGroup::TABLE,
                                label: ModelService::getModelLabel(AttributeGroup::TABLE),
                                optionLabel: AttributeGroupElement::LABEL,
                                optionValue: AttributeGroupElement::HANDLE,
                                options: $attributeGroupOptions,
                                routes: RouteService::getNames(AttributeGroup::TABLE),
                            )
                            ->addOption(
                                identifier: Attribute::TABLE,
                                label: ModelService::getModelLabel(Attribute::TABLE),
                                optionLabel: AttributeGroupElement::LABEL,
                                optionValue: AttributeGroupElement::HANDLE,
                                options: $attributeOptions,
                                routes: RouteService::getNames(Attribute::TABLE),
                            ),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
