<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Tables;

#region USE

use Narsil\Base\Http\Data\TanStackTables\Columns\DateTimeColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\NumberColumn;
use Narsil\Base\Http\Data\TanStackTables\Columns\TextColumn;
use Narsil\Base\Implementations\Table as BaseTable;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntityTable extends BaseTable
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

        parent::__construct(Entity::TABLE . '.type.' . $pimTable->getKey());
    }

    #endregion

    #region PROPERTIES

    /**
     * @var Table
     */
    protected Table $pimTable;

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function columns(): array
    {
        return [
            NumberColumn::make(
                id: Entity::ID,
                visibility: true
            ),
            TextColumn::make(
                id: EntityRevision::TITLE,
                visibility: true
            ),
            TextColumn::make(
                id: 'status',
                header: trans('narsil::ui.status'),
                visibility: true
            ),
            DateTimeColumn::make(
                id: Entity::UPDATED_AT,
                visibility: true
            ),
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function routes(): array
    {
        return [
            'create' => 'entities.create',
            'edit' => 'entities.edit',
            'parameter' => 'entity',
            'parameters' => [
                'pimTable' => $this->pimTable->{Table::HANDLE},
            ],
        ];
    }

    #endregion
}
