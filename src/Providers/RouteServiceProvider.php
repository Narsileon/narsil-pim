<?php

declare(strict_types=1);

namespace Narsil\Pim\Providers;

final class RouteServiceProvider extends PimServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->bootPimRoutes(__DIR__ . '/../../routes/pim.php');
    }

    #endregion
}
