<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Controllers\Collections;

#region USE

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Http\Controllers\RenderController;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;

#endregion

final class CollectionIndexController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param Request $request
     *
     * @return View
     */
    public function __invoke(Request $request): View
    {
        Gate::authorize(AbilityEnum::VIEW_ANY, Entity::class);

        $items = Table::query()->withoutEagerLoads()->orderBy(Table::ID)->get()->map(function (Table $table): array
        {
            return [
                'href' => route('entities.index', ['pimTable' => $table->{Table::HANDLE}]),
                'icon' => $table->{Table::ICON} ?? 'fa-solid-database',
                'name' => $table->{Table::PLURAL},
            ];
        });

        return $this->renderBlade('narsil::pages.summary.index', [
            'items' => $items,
        ]);
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getDescription(): string
    {
        return $this->getTitle();
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil-pim::ui.collections');
    }

    #endregion
}
