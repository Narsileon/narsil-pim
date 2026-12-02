<?php

declare(strict_types=1);

namespace Narsil\Pim\Database\Factories;

#region USE

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

class TableTabFactory extends Factory
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function definition(): array
    {
        $slug = $this->faker->slug(1);

        return [
            TableTab::HANDLE => Str::snake($slug),
            TableTab::LABEL => Str::headline($slug),
        ];
    }

    #endregion
}
