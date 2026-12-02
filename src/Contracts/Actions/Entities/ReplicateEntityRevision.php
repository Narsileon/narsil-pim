<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Entities;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

interface ReplicateEntityRevision extends Action
{
    #region PUBLIC METHODS

    /**
     * @param EntityRevision $entity
     *
     * @return EntityRevision
     */
    public function run(EntityRevision $entity): EntityRevision;

    #endregion
}
