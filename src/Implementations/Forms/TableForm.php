<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\IconInputData;
use Narsil\Base\Http\Data\Forms\Inputs\RelationsInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Services\ModelService;
use Narsil\Base\Services\RouteService;
use Narsil\Pim\Contracts\Forms\TableForm as Contract;
use Narsil\Pim\Contracts\Forms\TableTabElementForm;
use Narsil\Pim\Contracts\Forms\TableTabForm;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

class TableForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model);

        $this->routes(RouteService::getNames(Table::TABLE));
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
                id: 'definition',
                label: trans('narsil::ui.definition'),
                elements: [
                    new FieldData(
                        id: Table::HANDLE,
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Table::ICON,
                        input: new IconInputData(defaultValue: 'fa-solid-database'),
                    ),
                    new FieldData(
                        id: Table::SINGULAR,
                        required: true,
                        translatable: true,
                        width: 50,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Table::PLURAL,
                        required: true,
                        translatable: true,
                        width: 50,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Table::RELATION_TABS,
                        input: new RelationsInputData()
                            ->set('form', app(TableTabForm::class))
                            ->intermediate(
                                label: trans('narsil::validation.attributes.tab'),
                                optionLabel: TableTab::LABEL,
                                optionValue: TableTab::HANDLE,
                                relation: new FieldData(
                                    id: TableTab::RELATION_ELEMENTS,
                                    input: new RelationsInputData()
                                        ->set('form', app(TableTabElementForm::class))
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
                            ),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
