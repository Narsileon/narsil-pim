<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Controllers\Entities;

#region USE

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Http\Data\Forms\Inputs\EntityInputData;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntitySearchController
{
    #region PUBLIC METHODS

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        Gate::authorize(AbilityEnum::VIEW_ANY, Entity::class);
        $data = $request->validate([
            'search' => [FormRule::NULLABLE, FormRule::STRING, FormRule::max(200)],
            EntityInputData::COLLECTIONS => [FormRule::SOMETIMES, FormRule::LIST],
            EntityInputData::COLLECTIONS . '.*' => [FormRule::INTEGER],
        ]);
        $query = Entity::query()
            ->with([Entity::RELATION_DRAFT, Entity::RELATION_PUBLISHED_REVISION, Entity::RELATION_REVISIONS]);

        if (!empty($data[EntityInputData::COLLECTIONS]))
        {
            $query->whereIn(Entity::TABLE_ID, $data[EntityInputData::COLLECTIONS]);
        }

        if (!empty($data['search']))
        {
            $query->whereHas(Entity::RELATION_REVISIONS, function ($query) use ($data): void
            {
                $query->where(EntityRevision::TITLE . '->' . app()->getLocale(), 'ilike', '%' . $data['search'] . '%');
            });
        }
        $options = $query->orderBy(Entity::ID)->limit(50)->get()->map(function (Entity $entity)
        {
            return $entity->toOption();
        })->all();

        return response()->json($options);
    }

    #endregion
}
