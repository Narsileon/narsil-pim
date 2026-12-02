<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Requests\TableFormRequest as Contract;
use Narsil\Pim\Models\Collections\Table;

#endregion

class TableFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        if ($this->table)
        {
            return Gate::allows(AbilityEnum::UPDATE, $this->table);
        }

        return Gate::allows(AbilityEnum::CREATE, Table::class);
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        return [
            Table::HANDLE => [
                FormRule::ALPHA_DASH,
                FormRule::LOWERCASE,
                FormRule::doesntStartWith('-'),
                FormRule::doesntEndWith('-'),
                FormRule::REQUIRED,
                FormRule::unique(
                    Table::class,
                    Table::HANDLE,
                )->ignore($this->table?->{Table::ID}),
            ],
            Table::ICON => [
                FormRule::NULLABLE,
                FormRule::STRING,
                FormRule::max(255),
            ],
            Table::PLURAL => [
                FormRule::LIST,
                FormRule::REQUIRED,
            ],
            Table::SINGULAR => [
                FormRule::LIST,
                FormRule::REQUIRED,
            ],

            Table::RELATION_TABS => [
                FormRule::LIST,
                FormRule::SOMETIMES,
                FormRule::NULLABLE,
            ],
        ];
    }

    #endregion
}
