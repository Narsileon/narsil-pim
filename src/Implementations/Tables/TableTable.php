<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Tables;

#region USE

use Narsil\Base\Http\Data\TanStackTables\Columns\DateTimeColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\NumberColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\TextColumn;
use Narsil\Base\Implementations\Table as BaseTable;
use Narsil\Base\Services\ModelService;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

class TableTable extends BaseTable
{
    #region CONSTRUCTOR

    /**
     * @return void
     */
    public function __construct()
    {
        parent::__construct(Table::TABLE);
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
                id: Table::ID,
                visibility: true,
            ),
            TextColumn::make(
                id: Table::HANDLE,
                visibility: true,
            ),
            TextColumn::make(
                id: Table::SINGULAR,
                visibility: true,
            ),
            TextColumn::make(
                id: Table::PLURAL,
                visibility: true,
            ),
            NumberColumn::make(
                enableColumnFilter: false,
                header: ModelService::getTableLabel(TableTab::TABLE),
                id: Table::COUNT_TABS,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: Table::CREATED_AT,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: Table::UPDATED_AT,
                visibility: true,
            ),
        ];
    }

    #endregion
}
