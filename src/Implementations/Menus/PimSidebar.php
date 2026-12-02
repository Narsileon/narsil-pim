<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Menus;

#region USE

use Illuminate\Support\Str;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\Menu;
use Narsil\Base\Services\DatabaseService;
use Narsil\Base\Services\ModelService;
use Narsil\Base\Services\PermissionService;
use Narsil\Base\Support\MenuItem;
use Narsil\Pim\Contracts\Menus\PimSidebar as Contract;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;

#endregion

final class PimSidebar extends Menu implements Contract
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function content(): array
    {
        $this->add(new MenuItem('pim.dashboard')
            ->icon('fa-solid-chart-pie')
            ->label(trans('narsil::ui.dashboard'), false)
            ->route('pim.home'));

        foreach (Table::query()->withoutEagerLoads()->orderBy(Table::ID)->get() as $pimTable)
        {
            $this->add(new MenuItem('pim.' . $pimTable->{Table::HANDLE})
                ->group(trans('narsil-pim::ui.collections'))
                ->icon($pimTable->{Table::ICON} ?? 'fa-solid-database')
                ->label($pimTable->{Table::PLURAL}, false)
                ->route('entities.index')
                ->parameters(['pimTable' => $pimTable->{Table::HANDLE}])
                ->permissions([PermissionService::getName(Entity::TABLE, AbilityEnum::VIEW_ANY)]));
        }

        foreach ([
            DatabaseService::getUnqualifiedTableName(Table::TABLE) => [Table::TABLE, 'fa-solid-clipboard-list'],
            DatabaseService::getUnqualifiedTableName(AttributeGroup::TABLE) => [AttributeGroup::TABLE, 'fa-solid-list-squares'],
            DatabaseService::getUnqualifiedTableName(Attribute::TABLE) => [Attribute::TABLE, 'fa-solid-square-pen'],
        ] as $name => [$table, $icon])
        {
            $this->add(new MenuItem('pim.' . $name)
                ->group(trans('narsil::ui.structures'))
                ->icon($icon)
                ->label(ModelService::getTableLabel($table))
                ->route(Str::slug($name) . '.index')
                ->permissions([PermissionService::getName($table, AbilityEnum::VIEW_ANY)]));
        }

        return parent::content();
    }

    #endregion
}
