<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Entities;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

interface CreateEntityRevision extends Action
{
    #region PUBLIC METHODS

    /**
     * @param Entity $entity
     * @param Table $pimTable
     * @param array $attributes
     *
     * @return EntityRevision
     */
    public function run(Entity $entity, Table $pimTable, array $attributes): EntityRevision;

    #endregion
}
