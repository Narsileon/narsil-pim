<?php

declare(strict_types=1);

namespace Narsil\Pim\Definitions;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Definitions\AbstractModelDefinition;
use Narsil\Base\Enums\ModelHookEventEnum;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\Attributes\ReplicateAttribute;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeOptions;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeValidationRules;
use Narsil\Pim\Contracts\Forms\AttributeForm;
use Narsil\Pim\Contracts\Requests\AttributeFormRequest;
use Narsil\Pim\Implementations\Tables\AttributeTable;
use Narsil\Pim\Models\Collections\Attribute;

#endregion

final class AttributeDefinition extends AbstractModelDefinition
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function editWith(): array
    {
        return [
            Attribute::RELATION_OPTIONS,
            Attribute::RELATION_VALIDATION_RULES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function form(): ?string
    {
        return AttributeForm::class;
    }

    /**
     * {@inheritDoc}
     */
    public function hooks(): array
    {
        $hook = function (ModelHookContext $context): void
        {
            if ($context->model instanceof Attribute)
            {
                app(SyncAttributeOptions::class)
                    ->run(
                        $context->model,
                        Arr::get($context->attributes, Attribute::RELATION_OPTIONS, [])
                    );
                app(SyncAttributeValidationRules::class)
                    ->run(
                        $context->model,
                        Arr::get($context->attributes, Attribute::RELATION_VALIDATION_RULES, [])
                    );
            }
        };

        return [
            ModelHookEventEnum::AFTER_STORE->value => [
                [
                    'hook' => $hook,
                    'priority' => 0,
                ],
            ],
            ModelHookEventEnum::AFTER_UPDATE->value => [
                [
                    'hook' => $hook,
                    'priority' => 0,
                ],
            ],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function indexWith(): array
    {
        return [
            Attribute::RELATION_OPTIONS,
            Attribute::RELATION_VALIDATION_RULES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function indexWithCount(): array
    {
        return [
            Attribute::RELATION_VALIDATION_RULES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function model(): string
    {
        return Attribute::class;
    }

    /**
     * {@inheritDoc}
     */
    public function morph(): ?string
    {
        return Attribute::TABLE;
    }

    /**
     * {@inheritDoc}
     */
    public function replicateAction(): ?string
    {
        return ReplicateAttribute::class;
    }

    /**
     * {@inheritDoc}
     */
    public function request(): ?string
    {
        return AttributeFormRequest::class;
    }

    /**
     * {@inheritDoc}
     */
    public function route(): string
    {
        return DatabaseService::getUnqualifiedTableName(Attribute::TABLE);
    }

    /**
     * {@inheritDoc}
     */
    public function table(): ?string
    {
        return AttributeTable::class;
    }

    #endregion
}
