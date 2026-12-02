<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Tables;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabElements;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabs as Contract;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

class SyncTableTabs extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Table $pimTable, array $tabs): Table
    {
        $uuids = [];

        foreach ($tabs as $key => $tab)
        {
            $tableTab = TableTab::updateOrCreate([
                TableTab::TABLE_ID => $pimTable->{Table::ID},
                TableTab::HANDLE => Arr::get($tab, TableTab::HANDLE),
            ], [
                TableTab::POSITION => $key,
                TableTab::LABEL => Arr::get($tab, TableTab::LABEL),
            ]);

            app(SyncTableTabElements::class)
                ->run($tableTab, Arr::get($tab, TableTab::RELATION_ELEMENTS, []));

            $uuids[] = $tableTab->{TableTab::UUID};
        }

        $pimTable
            ->tabs()
            ->whereNotIn(TableTab::UUID, $uuids)
            ->delete();

        return $pimTable;
    }

    #endregion
}
