<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Resources\Entities;

#region USE

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Narsil\Pim\Contracts\Resources\EntityContentResource;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntityFormResource extends JsonResource
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function toArray(Request $request): array
    {
        $entity = $this->resource;
        $revision = $entity->revision();
        $revisionAttributes = $revision?->toArrayWithTranslations() ?? [];
        $revisionTranslations = $revision?->getTranslations() ?? [];
        $attributes = $entity->attributesToArray();

        $data = collect($revisionAttributes)
            ->merge($revisionTranslations)
            ->merge($attributes)
            ->all();
        $data[EntityRevision::CONTENT] = [];

        if ($revision)
        {
            $revision->loadMissing([
                EntityRevision::RELATION_NODES . '.' . EntityNode::RELATION_ELEMENT,
                EntityRevision::RELATION_NODES . '.' . EntityNode::RELATION_RELATIONS,
            ]);
            $data[EntityRevision::CONTENT] = app(EntityContentResource::class, ['resource' => $revision])
                ->toArray($request);
        }

        foreach ([EntityRevision::PUBLISHED_FROM, EntityRevision::PUBLISHED_TO] as $key)
        {
            if ($revision?->{$key})
            {
                $data[$key] = $revision->{$key}->format('Y-m-d\TH:i');
            }
        }

        return $data;
    }

    #endregion
}
