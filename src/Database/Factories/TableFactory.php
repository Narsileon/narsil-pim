<?php

declare(strict_types=1);

namespace Narsil\Pim\Database\Factories;

#region USE

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Narsil\Pim\Models\Collections\Table;

#endregion

class TableFactory extends Factory
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function definition(): array
    {
        $slug = $this->faker->slug(1);

        return [
            Table::HANDLE => Str::snake($slug),
            Table::SINGULAR => Str::headline($slug),
            Table::PLURAL => Str::headline($slug),
        ];
    }

    #endregion
}
