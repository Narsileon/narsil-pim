<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Tables;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\Table;

#endregion

interface ReplicateTable extends Action
{
    #region PUBLIC METHODS

    /**
     * @param Table $pimTable
     *
     * @return Table
     */
    public function run(Table $pimTable): Table;

    #endregion
}
