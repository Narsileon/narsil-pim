<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Tables;

#region USE

use Narsil\Base\Http\Data\TanStackTables\Columns\DateTimeColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\NumberColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\TextColumn;
use Narsil\Base\Implementations\Table as BaseTable;
use Narsil\Base\Services\ModelService;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

class AttributeGroupTable extends BaseTable
{
    #region CONSTRUCTOR

    /**
     * @return void
     */
    public function __construct()
    {
        parent::__construct(AttributeGroup::TABLE);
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
                id: AttributeGroup::ID,
                visibility: true,
            ),
            TextColumn::make(
                id: AttributeGroup::HANDLE,
                visibility: true,
            ),
            TextColumn::make(
                id: AttributeGroup::LABEL,
                visibility: true,
            ),
            NumberColumn::make(
                enableColumnFilter: false,
                header: ModelService::getTableLabel(Attribute::TABLE),
                id: AttributeGroup::COUNT_ATTRIBUTES,
                visibility: true,
            ),
            NumberColumn::make(
                enableColumnFilter: false,
                header: ModelService::getTableLabel(AttributeGroup::TABLE),
                id: AttributeGroup::COUNT_ATTRIBUTE_GROUPS,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: AttributeGroup::CREATED_AT,
                visibility: true,
            ),
            DateTimeColumn::make(
                id: AttributeGroup::UPDATED_AT,
                visibility: true,
            ),
        ];
    }

    #endregion
}
