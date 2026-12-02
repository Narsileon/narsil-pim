<?php

declare(strict_types=1);

namespace Narsil\Pim\Providers;

#region USE

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

#endregion

abstract class PimServiceProvider extends ServiceProvider
{
    #region PROTECTED METHODS

    /**
     * @param string $path
     *
     * @return void
     */
    protected function bootApiRoutes(string $path): void
    {
        Route::middleware([
            'api',
            'auth:sanctum',
        ])
            ->prefix('api')
            ->as('api.')
            ->group($path);
    }

    /**
     * @param string $path
     *
     * @return void
     */
    protected function bootNarsilRoutes(string $path): void
    {
        Route::middleware([
            'web',
            'narsil',
        ])
            ->prefix('narsil')
            ->group($path);
    }

    /**
     * @param string $path
     *
     * @return void
     */
    protected function bootPimRoutes(string $path): void
    {
        Route::middleware([
            'web',
            'narsil',
        ])
            ->prefix('narsil/pim')
            ->group($path);
    }

    /**
     * @param string $path
     *
     * @return void
     */
    protected function bootWebRoutes(string $path): void
    {
        Route::middleware([
            'web',
        ])
            ->group($path);
    }

    #endregion
}
