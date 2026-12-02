<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Requests\AttributeGroupFormRequest as Contract;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

class AttributeGroupFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        if ($this->attributeGroup)
        {
            return Gate::allows(AbilityEnum::UPDATE, $this->attributeGroup);
        }

        return Gate::allows(AbilityEnum::CREATE, AttributeGroup::class);
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            AttributeGroup::COLLAPSIBLE => [
                FormRule::BOOLEAN,
            ],
            AttributeGroup::HANDLE => [
                FormRule::ALPHA_DASH,
                FormRule::LOWERCASE,
                FormRule::doesntStartWith('-'),
                FormRule::doesntEndWith('-'),
                FormRule::REQUIRED,
                FormRule::unique(
                    AttributeGroup::class,
                    AttributeGroup::HANDLE,
                )->ignore($this->attributeGroup?->{AttributeGroup::ID}),

            ],
            AttributeGroup::LABEL => [
                FormRule::REQUIRED,
            ],
            AttributeGroup::VIRTUAL => [
                FormRule::BOOLEAN,
            ],

            AttributeGroup::RELATION_ELEMENTS => [
                FormRule::LIST,
                FormRule::NULLABLE,
                FormRule::SOMETIMES,
            ],
        ];
    }

    #endregion
}
