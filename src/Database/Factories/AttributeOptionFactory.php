<?php

declare(strict_types=1);

namespace Narsil\Pim\Database\Factories;

#region USE

use Illuminate\Database\Eloquent\Factories\Factory;
use Narsil\Pim\Models\Collections\AttributeOption;

#endregion

class AttributeOptionFactory extends Factory
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function definition(): array
    {
        return [
            AttributeOption::LABEL => $this->faker->words(1),
            AttributeOption::VALUE => $this->faker->randomNumber(6),
        ];
    }

    #endregion
}
