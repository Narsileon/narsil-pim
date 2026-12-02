<?php

declare(strict_types=1);

namespace Narsil\Pim\Observers;

#region USE

use Illuminate\Validation\ValidationException;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntityRevisionObserver
{
    #region PUBLIC METHODS

    /**
     * @param EntityRevision $model
     *
     * @return void
     */
    public function updating(EntityRevision $model): void
    {
        if ($model->getOriginal(EntityRevision::REVISION) > 0 && $model->isDirty([
            ...EntityRevision::SETTINGS,
            EntityRevision::ENTITY_ID,
            EntityRevision::REVISION,
            EntityRevision::TABLE_ID,
        ]))
        {
            throw ValidationException::withMessages([EntityRevision::CONTENT => 'Saved entity snapshots cannot be edited.']);
        }
    }

    #endregion
}
