<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Narsil;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Requests\AttributeFormRequest as Contract;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class AttributeFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        if ($this->attribute)
        {
            return Gate::allows(AbilityEnum::UPDATE, $this->attribute);
        }

        return Gate::allows(AbilityEnum::CREATE, Attribute::class);
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        $rules = [
            Attribute::DESCRIPTION => [
                FormRule::LIST,
                FormRule::NULLABLE,
            ],
            Attribute::HANDLE => [
                FormRule::ALPHA_DASH,
                FormRule::LOWERCASE,
                FormRule::doesntStartWith('-'),
                FormRule::doesntEndWith('-'),
                FormRule::REQUIRED,
                FormRule::unique(
                    Attribute::class,
                    Attribute::HANDLE,
                )->ignore($this->attribute?->{Attribute::ID}),
            ],
            Attribute::LABEL => [
                FormRule::LIST,
                FormRule::REQUIRED,
            ],
            Attribute::PLACEHOLDER => [
                FormRule::LIST,
                FormRule::NULLABLE,
            ],
            Attribute::SETTINGS => [
                FormRule::LIST,
                FormRule::NULLABLE,
                FormRule::SOMETIMES,
            ],
            Attribute::TYPE => [
                FormRule::STRING,
                FormRule::REQUIRED,
            ],

            Attribute::RELATION_OPTIONS => [
                FormRule::LIST,
                FormRule::NULLABLE,
                FormRule::SOMETIMES,
            ],
            Attribute::RELATION_VALIDATION_RULES => [
                FormRule::LIST,
                FormRule::NULLABLE,
                FormRule::SOMETIMES,
            ],
        ];

        $input = app(Narsil::class)->fieldsFor('pim')[$this->input(Attribute::TYPE)] ?? null;

        $fields = app(Narsil::class)->fieldsFor('pim');
        $fieldTypes = collect($fields)
            ->keys()
            ->all();

        $rules[Attribute::TYPE][] = Rule::in($fieldTypes);

        if ($input)
        {
            foreach ($input::settingsRules() as $key => $value)
            {
                $rules[Attribute::SETTINGS . '.' . $key] = $value;
            }
        }

        return $rules;
    }

    #endregion
}
