<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Attributes;

#region USE

use Narsil\Base\Implementations\Action;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\Attributes\ReplicateAttribute as Contract;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeOptions;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeValidationRules;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

class ReplicateAttribute extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Attribute $attribute): Attribute
    {
        $replicated = $attribute->replicate();

        $replicated
            ->fill([
                Attribute::HANDLE => DatabaseService::generateUniqueValue($replicated, Attribute::HANDLE, $attribute->{Attribute::HANDLE}),
            ])
            ->save();

        $options = $attribute->options()->get()->toArray();

        app(SyncAttributeOptions::class)
            ->run($replicated, $options);

        $validationRules = $attribute->{Attribute::RELATION_VALIDATION_RULES}->pluck(ValidationRule::ID)->toArray();

        app(SyncAttributeValidationRules::class)
            ->run($replicated, $validationRules);

        return $replicated;
    }

    #endregion
}
