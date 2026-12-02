<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Narsil\Base\Helpers\Translator;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FieldsetData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\CheckboxInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SelectInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Narsil;
use Narsil\Base\Services\FormService;
use Narsil\Base\Services\ModelService;
use Narsil\Base\Services\RouteService;
use Narsil\Pim\Contracts\Forms\AttributeForm as Contract;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class AttributeForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model);

        $this->routes(RouteService::getNames(Attribute::TABLE));
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return array<OptionData>
     */
    protected static function getTypeOptions(): array
    {
        $options = [];

        foreach (app(Narsil::class)->fieldsFor('pim') as $type => $input)
        {
            $label = Translator::trans("inputs.$type");

            $options[] = new OptionData(
                value: $type,
                label: $label,
            );
        }

        usort($options, function (OptionData $a, OptionData $b)
        {
            return strcmp($a->label, $b->label);
        });

        return $options;
    }

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        $validationRuleOptions = FormService::getOptions(ValidationRule::class);

        $settings = [];

        $type = Arr::get($this->model, Attribute::TYPE);

        if (request()->header('X-Narsil-Form-Reload') === 'true')
        {
            $type = request()->input(Attribute::TYPE);
        }

        if ($type)
        {
            $concrete = app(Narsil::class)->fieldsFor('pim')[$type] ?? null;

            if ($concrete)
            {
                $settings = $concrete::getInputForm(Attribute::SETTINGS);
            }
        }

        $typeOptions = static::getTypeOptions();

        return [
            new FormStepData(
                id: 'definition',
                label: trans('narsil::ui.definition'),
                elements: [
                    new FieldData(
                        id: Attribute::HANDLE,
                        description: ModelService::getAttributeDescription(Attribute::TABLE, Attribute::HANDLE),
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Attribute::LABEL,
                        description: ModelService::getAttributeDescription(Attribute::TABLE, Attribute::LABEL),
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Attribute::DESCRIPTION,
                        description: ModelService::getAttributeDescription(Attribute::TABLE, Attribute::DESCRIPTION),
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: Attribute::TYPE,
                        required: true,
                        input: new SelectInputData(
                            options: $typeOptions,
                        )
                            ->reload('form'),
                    ),
                    ...($settings ? [
                        new FieldsetData(
                            id: Attribute::SETTINGS,
                            label: trans('narsil::ui.settings'),
                            elements: $settings,
                        )->virtual(true),
                    ] : []),
                ],
            ),
            new FormStepData(
                id: 'validation',
                label: trans('narsil::ui.validation'),
                elements: [
                    new FieldData(
                        id: Attribute::RELATION_VALIDATION_RULES,
                        label: ModelService::getTableLabel(ValidationRule::TABLE),
                        input: new CheckboxInputData(
                            options: $validationRuleOptions->toArray(),
                        ),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
