<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Tables;

#region USE

use Narsil\Base\Http\Data\TanStackTables\Columns\DateTimeColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\NumberColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\TextColumn;
use Narsil\Base\Implementations\Table as BaseTable;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Services\ModelService;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class AttributeTable extends BaseTable
{
    #region CONSTRUCTOR

    /**
     * @return void
     */
    public function __construct()
    {
        parent::__construct(Attribute::TABLE);
    }

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function columns(): array
    {
        return [
            NumberColumn::make(
                id: Attribute::ID,
                visibility: true,
            ),
            TextColumn::make(
                id: Attribute::HANDLE,
                visibility: true,
            ),
            TextColumn::make(
                id: Attribute::LABEL,
                visibility: true,
            ),
            TextColumn::make(
                id: Attribute::DESCRIPTION,
            ),
            TextColumn::make(
                id: Attribute::PLACEHOLDER,
            ),
            NumberColumn::make(
                enableColumnFilter: false,
                header: ModelService::getTableLabel(ValidationRule::TABLE),
                id: Attribute::COUNT_VALIDATION_RULES,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: Attribute::CREATED_AT,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: Attribute::UPDATED_AT,
                visibility: true,
            ),
        ];
    }

    #endregion
}
