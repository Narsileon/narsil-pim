<?php

declare(strict_types=1);

namespace Narsil\Pim\Definitions;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Definitions\AbstractModelDefinition;
use Narsil\Base\Enums\ModelHookEventEnum;
use Narsil\Base\Http\Data\ModelHookContext;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Contracts\Actions\AttributeGroups\ReplicateAttributeGroup;
use Narsil\Pim\Contracts\Actions\AttributeGroups\SyncAttributeGroupElements;
use Narsil\Pim\Contracts\Forms\AttributeGroupForm;
use Narsil\Pim\Contracts\Requests\AttributeGroupFormRequest;
use Narsil\Pim\Implementations\Tables\AttributeGroupTable;
use Narsil\Pim\Models\Collections\AttributeGroup;

#endregion

final class AttributeGroupDefinition extends AbstractModelDefinition
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function editWith(): array
    {
        return [
            AttributeGroup::RELATION_ATTRIBUTE_GROUPS,
            AttributeGroup::RELATION_ELEMENTS,
            AttributeGroup::RELATION_ATTRIBUTES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function form(): ?string
    {
        return AttributeGroupForm::class;
    }

    /**
     * {@inheritDoc}
     */
    public function hooks(): array
    {
        $hook = function (ModelHookContext $context): void
        {
            if ($context->model instanceof AttributeGroup)
            {
                app(SyncAttributeGroupElements::class)
                    ->run(
                        $context->model,
                        Arr::get($context->attributes, AttributeGroup::RELATION_ELEMENTS, [])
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
            AttributeGroup::RELATION_ATTRIBUTE_GROUPS,
            AttributeGroup::RELATION_ELEMENTS,
            AttributeGroup::RELATION_ATTRIBUTES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function indexWithCount(): array
    {
        return [
            AttributeGroup::RELATION_ATTRIBUTE_GROUPS,
            AttributeGroup::RELATION_ATTRIBUTES,
        ];
    }

    /**
     * {@inheritDoc}
     */
    public function model(): string
    {
        return AttributeGroup::class;
    }

    /**
     * {@inheritDoc}
     */
    public function morph(): ?string
    {
        return AttributeGroup::TABLE;
    }

    /**
     * {@inheritDoc}
     */
    public function replicateAction(): ?string
    {
        return ReplicateAttributeGroup::class;
    }

    /**
     * {@inheritDoc}
     */
    public function request(): ?string
    {
        return AttributeGroupFormRequest::class;
    }

    /**
     * {@inheritDoc}
     */
    public function route(): string
    {
        return DatabaseService::getUnqualifiedTableName(AttributeGroup::TABLE);
    }

    /**
     * {@inheritDoc}
     */
    public function table(): ?string
    {
        return AttributeGroupTable::class;
    }

    #endregion
}
