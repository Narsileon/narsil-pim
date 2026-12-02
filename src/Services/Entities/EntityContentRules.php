<?php

declare(strict_types=1);

namespace Narsil\Pim\Services\Entities;

#region USE

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Narsil\Base\Enums\OperatorEnum;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\InputData;
use Narsil\Base\Http\Data\Forms\Inputs\TableInputData;
use Narsil\Base\Models\Forms\AbstractFormCondition;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Narsil;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

final class EntityContentRules
{
    #region CONSTRUCTOR

    /**
     * @param Table $pimTable
     *
     * @return void
     */
    public function __construct(Table $pimTable)
    {
        $this->pimTable = $pimTable;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var Table
     */
    protected readonly Table $pimTable;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return array
     */
    public function attributes(): array
    {
        $attributes = [];

        foreach ($this->pimTable->{Table::RELATION_TABS} as $tableTab)
        {
            $this->populateAttributes($attributes, $tableTab->{TableTab::RELATION_ELEMENTS});
        }

        return $attributes;
    }

    /**
     * @param array $values
     *
     * @return array
     */
    public function rules(array $values = []): array
    {
        $rules = [];

        foreach ($this->pimTable->{Table::RELATION_TABS} as $tableTab)
        {
            $this->populateRules($rules, $tableTab->{TableTab::RELATION_ELEMENTS}, null, $values);
        }

        return $rules;
    }

    /**
     * @param Collection $elements
     * @param array $values
     *
     * @return array
     */
    public function rulesForElements(Collection $elements, array $values = []): array
    {
        $rules = [];
        $this->populateRules($rules, $elements, null, $values);

        return $rules;
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @param mixed $actual
     * @param string $operator
     * @param string $expected
     *
     * @return bool
     */
    protected function conditionMatches(mixed $actual, string $operator, string $expected): bool
    {
        $scalar = '';

        if (is_scalar($actual))
        {
            $scalar = (string) $actual;
        }

        $contains = Str::contains($scalar, $expected);

        if (is_array($actual))
        {
            $contains = in_array($expected, $actual);
        }

        $actualTime = strtotime($scalar);
        $expectedTime = strtotime($expected);

        return match ($operator)
        {
            OperatorEnum::AFTER->value => $actualTime !== false && $expectedTime !== false && $actualTime > $expectedTime,
            OperatorEnum::AFTER_OR_EQUAL->value => $actualTime !== false && $expectedTime !== false && $actualTime >= $expectedTime,
            OperatorEnum::BEFORE->value => $actualTime !== false && $expectedTime !== false && $actualTime < $expectedTime,
            OperatorEnum::BEFORE_OR_EQUAL->value => $actualTime !== false && $expectedTime !== false && $actualTime <= $expectedTime,
            OperatorEnum::CONTAINS->value => $contains,
            OperatorEnum::DOESNT_END_WITH->value => !Str::endsWith($scalar, $expected),
            OperatorEnum::DOESNT_START_WITH->value => !Str::startsWith($scalar, $expected),
            OperatorEnum::ENDS_WITH->value => Str::endsWith($scalar, $expected),
            OperatorEnum::EQUALS->value => $scalar === $expected,
            OperatorEnum::GREATER_THAN->value => is_numeric($scalar) && is_numeric($expected) && (float) $scalar > (float) $expected,
            OperatorEnum::GREATER_THAN_OR_EQUAL->value => is_numeric($scalar) && is_numeric($expected) && (float) $scalar >= (float) $expected,
            OperatorEnum::LESS_THAN->value => is_numeric($scalar) && is_numeric($expected) && (float) $scalar < (float) $expected,
            OperatorEnum::LESS_THAN_OR_EQUAL->value => is_numeric($scalar) && is_numeric($expected) && (float) $scalar <= (float) $expected,
            OperatorEnum::NOT_CONTAINS->value => !$contains,
            OperatorEnum::NOT_EQUALS->value => $scalar !== $expected,
            OperatorEnum::STARTS_WITH->value => Str::startsWith($scalar, $expected),
            default => false,
        };
    }

    /**
     * @param AbstractFormElement $element
     * @param ?string $path
     * @param array $values
     *
     * @return bool
     */
    protected function conditionsMatch(AbstractFormElement $element, ?string $path, array $values): bool
    {
        return $element->{AbstractFormElement::RELATION_CONDITIONS}->every(function ($condition) use ($path, $values): bool
        {
            $handle = $condition->{AbstractFormCondition::HANDLE};
            $key = $handle;

            if ($path)
            {
                $key = $path . '.' . $handle;
            }

            return $this->conditionMatches(
                Arr::get($values, $key),
                $condition->{AbstractFormCondition::OPERATOR},
                $condition->{AbstractFormCondition::VALUE},
            );
        });
    }

    /**
     * @param array $attributes
     * @param Collection $elements
     * @param ?string $path
     *
     * @return void
     */
    protected function populateAttributes(array &$attributes, Collection $elements, ?string $path = null): void
    {
        foreach ($elements as $element)
        {
            $handle = $element->{AbstractFormElement::HANDLE};

            $key = $handle;

            if ($path)
            {
                $key = "$path.$handle";
            }

            if ($element->{AbstractFormElement::BASE_TYPE} === Attribute::TABLE)
            {
                $attributes[$key] = $handle;
            }
            else
            {
                $attributeGroup = $element->{AbstractFormElement::RELATION_BASE};

                $nextPath = $key;

                if ($attributeGroup->{AttributeGroup::VIRTUAL})
                {
                    $nextPath = $path;
                }

                $this->populateAttributes($attributes, $attributeGroup->{AttributeGroup::RELATION_ELEMENTS}, $nextPath);
            }
        }
    }

    /**
     * @param array $rules
     * @param Collection $elements
     * @param ?string $path
     * @param array $values
     *
     * @return void
     */
    protected function populateRules(array &$rules, Collection $elements, ?string $path = null, array $values = []): void
    {
        foreach ($elements as $element)
        {
            $handle = $element->{AbstractFormElement::HANDLE};

            $key = $handle;

            if ($path)
            {
                $key = "$path.$handle";
            }

            if ($element->{AbstractFormElement::BASE_TYPE} === Attribute::TABLE)
            {
                $attribute = $element->{AbstractFormElement::RELATION_BASE};

                $attributeValidationRules = $attribute->{Attribute::RELATION_VALIDATION_RULES}
                    ->pluck(ValidationRule::HANDLE)
                    ->toArray();

                $inputClass = app(Narsil::class)->fields()[$attribute->{Attribute::TYPE}] ?? null;

                if ($inputClass)
                {
                    $settings = (array) $attribute->{Attribute::SETTINGS};
                    $inputRules = $inputClass::validationRules($settings);

                    $attributeValidationRules = collect($attributeValidationRules)
                        ->merge($inputRules)
                        ->all();
                }

                $attributeRules = [];

                if ($element->{AbstractFormElement::REQUIRED} && $this->conditionsMatch($element, $path, $values))
                {

                    $attributeRules[] = FormRule::REQUIRED;

                    if (Str::contains($path, 'children'))
                    {
                        $attributeRules[] = FormRule::SOMETIMES;
                    }
                }
                else
                {
                    $attributeRules[] = FormRule::SOMETIMES;
                    $attributeRules[] = FormRule::NULLABLE;
                }

                if ($element->{AbstractFormElement::TRANSLATABLE})
                {
                    $rules[$key] = collect([FormRule::LIST])
                        ->merge($attributeRules)
                        ->all();

                    $rules["$key.*"] = $attributeValidationRules;
                }
                elseif ($attribute->{Attribute::TYPE} === TableInputData::TYPE)
                {
                    $rules[$key] = collect([FormRule::LIST])
                        ->merge($attributeRules)
                        ->all();

                    foreach (Arr::get((array) $attribute->{Attribute::SETTINGS}, TableInputData::COLUMNS, []) as $column)
                    {
                        $columnRules = [FormRule::NULLABLE];

                        if (Arr::get($column, FieldData::REQUIRED, false))
                        {
                            $columnRules = [FormRule::REQUIRED];
                        }

                        $columnInput = Arr::get($column, FieldData::INPUT, []);
                        $columnType = Arr::get($columnInput, InputData::TYPE);
                        $columnClass = app(Narsil::class)->fields()[$columnType] ?? null;

                        if ($columnClass)
                        {
                            $inputRules = $columnClass::validationRules((array) $columnInput);

                            $columnRules = collect($columnRules)
                                ->merge($inputRules)
                                ->all();
                        }

                        $columnKey = Arr::get($column, FieldData::ID);
                        $rules["$key.*.$columnKey"] = $columnRules;
                    }
                }
                else
                {
                    $rules[$key] = collect($attributeRules)
                        ->merge($attributeValidationRules)
                        ->all();
                }
            }
            else
            {
                $attributeGroup = $element->{AbstractFormElement::RELATION_BASE};

                $nextPath = $key;

                if ($attributeGroup->{AttributeGroup::VIRTUAL})
                {
                    $nextPath = $path;
                }

                $this->populateRules($rules, $attributeGroup->{AttributeGroup::RELATION_ELEMENTS}, $nextPath, $values);
            }
        }
    }

    #endregion
}
