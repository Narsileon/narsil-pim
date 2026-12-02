<?php

declare(strict_types=1);

namespace Narsil\Pim\Contracts\Actions\Entities;

#region USE

use Narsil\Base\Contracts\Action;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

interface SyncEntityNodes extends Action
{
    #region PUBLIC METHODS

    /**
     * @param EntityRevision $hostLocale
     * @param array $attributes
     *
     * @return EntityRevision
     */
    public function run(EntityRevision $hostLocale, array $attributes): EntityRevision;

    #endregion
}
