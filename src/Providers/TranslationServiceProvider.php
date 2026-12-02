<?php

declare(strict_types=1);

namespace Narsil\Pim\Providers;

#region USE

use Illuminate\Support\ServiceProvider;

#endregion

final class TranslationServiceProvider extends ServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__ . '/../../lang', 'narsil-pim');

        $this->publishes([
            __DIR__ . '/../../lang' => lang_path('vendor/narsil-pim'),
        ], 'narsil-pim-lang');
    }

    #endregion
}
