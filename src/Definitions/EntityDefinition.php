<?php

declare(strict_types=1);

namespace Narsil\Pim\Definitions;

#region USE

use Narsil\Base\Definitions\AbstractModelDefinition;
use Narsil\Base\Services\DatabaseService;
use Narsil\Pim\Models\Entities\Entity;

#endregion

final class EntityDefinition extends AbstractModelDefinition
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function model(): string
    {
        return Entity::class;
    }

    /**
     * {@inheritDoc}
     */
    public function operations(): array
    {
        return [];
    }

    /**
     * {@inheritDoc}
     */
    public function route(): string
    {
        return DatabaseService::getUnqualifiedTableName(Entity::TABLE);
    }

    #endregion
}
