<?php

declare(strict_types=1);

namespace Narsil\Pim\Definitions;

#region USE

use Narsil\Base\Definitions\AbstractModelDefinition;
use Narsil\Base\Enums\ModelHookEventEnum;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\Tables\ReplicateTable;
use Narsil\Pim\Contracts\Forms\TableForm;
use Narsil\Pim\Contracts\Requests\TableFormRequest;
use Narsil\Pim\Implementations\Hooks\Tables\SyncTableTabsHook;
use Narsil\Pim\Implementations\Tables\TableTable;
use Narsil\Pim\Models\Collections\Table;

#endregion

final class TableDefinition extends AbstractModelDefinition
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function editWith(): array
    {
        return [
            Table::RELATION_TABS,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function form(): ?string
    {
        return TableForm::class;
    }

    /**
     * {@inheritDoc}
     */
    public function hooks(): array
    {
        return [
            ModelHookEventEnum::AFTER_STORE->value => [
                [
                    'hook' => SyncTableTabsHook::class,
                    'priority' => 0,
                ],
            ],
            ModelHookEventEnum::AFTER_UPDATE->value => [
                [
                    'hook' => SyncTableTabsHook::class,
                    'priority' => 0,
                ],
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function indexWith(): array
    {
        return [
            Table::RELATION_TABS,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function indexWithCount(): array
    {
        return [
            Table::RELATION_TABS,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function model(): string
    {
        return Table::class;
    }

    /**
     * {@inheritDoc}
     */
    public function replicateAction(): ?string
    {
        return ReplicateTable::class;
    }

    /**
     * {@inheritDoc}
     */
    public function request(): ?string
    {
        return TableFormRequest::class;
    }

    /**
     * {@inheritDoc}
     */
    public function route(): string
    {
        return DatabaseService::getUnqualifiedTableName(Table::TABLE);
    }

    /**
     * {@inheritDoc}
     */
    public function table(): ?string
    {
        return TableTable::class;
    }

    #endregion
}
