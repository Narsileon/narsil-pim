<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Hooks\Tables;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Contracts\ModelHook;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabs;
use Narsil\Pim\Models\Collections\Table;

#endregion

final class SyncTableTabsHook implements ModelHook
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function handle(ModelHookContext $context): void
    {
        if ($context->model instanceof Table)
        {
            app(SyncTableTabs::class)
                ->run($context->model, Arr::get($context->attributes, Table::RELATION_TABS, []));
        }
    }

    #endregion
}
