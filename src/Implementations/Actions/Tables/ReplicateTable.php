<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Tables;

#region USE

use Narsil\Base\Implementations\Action;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\Tables\ReplicateTable as Contract;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabs;
use Narsil\Pim\Models\Collections\Table;

#endregion

class ReplicateTable extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Table $pimTable): Table
    {
        $replicated = $pimTable->replicate();

        $replicated
            ->fill([
                Table::HANDLE => DatabaseService::generateUniqueValue($replicated, Table::HANDLE, $pimTable->{Table::HANDLE}),
            ])
            ->save();

        $tableTabs = $pimTable->tabs()->get()->toArray();

        app(SyncTableTabs::class)
            ->run($replicated, $tableTabs);

        return $replicated;
    }

    #endregion
}
