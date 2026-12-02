<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Tables;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\Table;

#endregion

interface SyncTableTabs extends Action
{
    #region PUBLIC METHODS

    /**
     * @param Table $pimTable
     * @param array $tabs
     *
     * @return Table
     */
    public function run(Table $pimTable, array $tabs): Table;

    #endregion
}
