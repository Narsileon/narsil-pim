<?php

declare(strict_types=1);

namespace Narsil\Pim\Database\Factories;

#region USE

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class AttributeFactory extends Factory
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function definition(): array
    {
        $slug = $this->faker->slug(1);

        return [
            Attribute::HANDLE => Str::snake($slug),
            Attribute::LABEL => Str::headline($slug),
            Attribute::TYPE => 'text',
        ];
    }

    #endregion
}
