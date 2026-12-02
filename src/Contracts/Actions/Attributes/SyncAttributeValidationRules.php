<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Attributes;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

interface SyncAttributeValidationRules extends Action
{
    #region PUBLIC METHODS

    /**
     * @param Attribute $attribute
     * @param integer[] $validationRules
     *
     * @return Attribute
     */
    public function run(Attribute $attribute, array $validationRules): Attribute;

    #endregion
}
