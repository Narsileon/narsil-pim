<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Attributes;

#region USE

use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeValidationRules as Contract;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class SyncAttributeValidationRules extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Attribute $attribute, array $validationRules): Attribute
    {
        $attribute
            ->validation_rules()
            ->sync($validationRules);

        return $attribute;
    }

    #endregion
}
