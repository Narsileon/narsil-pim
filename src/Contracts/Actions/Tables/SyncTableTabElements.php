<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Tables;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

interface SyncTableTabElements extends Action
{
    #region PUBLIC METHODS

    /**
     * @param TableTab $tableTab
     * @param array $elements
     *
     * @return TableTab
     */
    public function run(TableTab $tableTab, array $elements): TableTab;

    #endregion
}
