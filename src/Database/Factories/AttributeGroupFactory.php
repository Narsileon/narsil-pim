<?php

declare(strict_types=1);

namespace Narsil\Pim\Database\Factories;

#region USE

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

class AttributeGroupFactory extends Factory
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function definition(): array
    {
        $slug = $this->faker->slug(1);

        return [
            AttributeGroup::HANDLE => Str::snake($slug),
            AttributeGroup::LABEL => Str::headline($slug),
        ];
    }

    #endregion
}
