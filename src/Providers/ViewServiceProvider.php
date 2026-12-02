<?php

declare(strict_types=1);

namespace Narsil\Pim\Providers;

#region USE

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Narsil\Pim\Contracts\Menus\PimSidebar;
use Narsil\Pim\Services\BreadcrumbService;

#endregion

final class ViewServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'narsil-pim');
        Blade::componentNamespace('Narsil\\Pim\\View\\Components', 'narsil-pim');
        View::composer('narsil::layouts.auth', function ($view): void
        {
            $data = $view->getData();
            $navigation = $data['navigation'];
            $navigation['sidebars']['pim'] = app(PimSidebar::class)->jsonSerialize();
            $sidebarName = $data['sidebarName'];

            if (Str::startsWith(request()->path(), 'narsil/pim'))
            {
                $sidebarName = 'pim';
                $navigation['breadcrumb'] = BreadcrumbService::getBreadcrumbs(request());
            }
            $view->with([
                'navigation' => $navigation,
                'sidebar' => $navigation['sidebars'][$sidebarName],
                'sidebarName' => $sidebarName,
            ]);
        });
    }

    #endregion
}
