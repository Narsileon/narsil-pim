<?php

declare(strict_types=1);

namespace Narsil\Pim\Services\Entities;

#region USE

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Narsil\Base\Contracts\Forms\TanStackTableForm;
use Narsil\Base\Http\Data\TanStackTables\DataTableData;
use Narsil\Base\Http\Data\TanStackTables\DataTablePreset;
use Narsil\Base\Models\Users\TanStackTable;
use Narsil\Pim\Implementations\Tables\EntityTable;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

final class EntityIndexService
{
    #region PUBLIC METHODS

    /**
     * @param Request $request
     * @param Table $pimTable
     *
     * @return array
     */
    public function data(Request $request, Table $pimTable): array
    {
        $table = new EntityTable($pimTable);
        $presets = $table->presets();
        $columns = $this->getColumns($table);
        $state = $this->getState($request, $presets, $columns);

        $query = $this->query($pimTable);

        if ($search = $state->global_filter)
        {
            $query->where(function (Builder $query) use ($search): void
            {
                foreach ([EntityRevision::TITLE, 'status'] as $column)
                {
                    $query->orWhereLike($column, '%' . $search . '%');
                }
            });
        }

        $state->applyColumnFilters($query);
        $state->applySorting($query);
        $paginator = $query
            ->orderBy(Entity::ID)
            ->paginate(perPage: $state->page_size)
            ->withQueryString();
        $payload = $paginator->toArray();
        $payload['data'] = $paginator
            ->getCollection()
            ->map(function (Entity $entity): array
            {
                return $entity->getAttributes();
            })->all();
        $payload['meta'] = [
            ...Arr::except($payload, ['data']),
            'columns' => $columns,
            'presets' => [
                'data' => $presets->map(function (TanStackTable $preset): DataTablePreset
                {
                    return DataTablePreset::fromModel($preset);
                }),
                'form' => TanStackTableForm::class,
            ],
            'routes' => $table->routes(),
            'selectable' => false,
            'state' => $state,
        ];
        $payload['links'] = ['prev' => $paginator->previousPageUrl(), 'next' => $paginator->nextPageUrl()];

        return $payload;
    }

    /**
     * @param Table $pimTable
     *
     * @return Builder
     */
    public function query(Table $pimTable): Builder
    {
        $locale = App::getLocale();
        $fallback = config('app.fallback_locale');
        $entities = Entity::query()
            ->withoutEagerLoads()
            ->where(Entity::TABLE_ID, $pimTable->getKey())
            ->select([Entity::TABLE . '.' . Entity::ID])
            ->selectRaw(
                'CASE WHEN ' . Entity::PUBLISHED_REVISION_UUID . ' IS NULL THEN ? ELSE ? END AS status',
                [trans('narsil::ui.unpublished'), trans('narsil::ui.published')],
            );

        foreach ([EntityRevision::TITLE, EntityRevision::UPDATED_AT] as $column)
        {
            $revision = EntityRevision::query()
                ->withoutEagerLoads()
                ->whereColumn(EntityRevision::ENTITY_ID, Entity::TABLE . '.' . Entity::ID)
                ->orderByRaw('CASE WHEN ' . EntityRevision::REVISION . ' = -1 THEN 0 ELSE 1 END')
                ->orderByDesc(EntityRevision::REVISION)
                ->limit(1);

            if ($column === EntityRevision::UPDATED_AT)
            {
                $revision->select($column);
            }
            else
            {
                $revision->selectRaw('COALESCE(' . $column . ' ->> ?, ' . $column . ' ->> ?)', [$locale, $fallback]);
            }

            $entities->selectSub($revision, $column);
        }

        return Entity::query()
            ->withoutEagerLoads()
            ->fromSub($entities, 'entity_index');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param EntityTable $table
     *
     * @return array
     */
    private function getColumns(EntityTable $table): array
    {
        return collect($table->columns())->map(function ($column): array
        {
            return $column->toArray();
        })->all();
    }

    /**
     * @param Request $request
     * @param Collection $presets
     * @param array $columns
     *
     * @return DataTableData
     */
    private function getState(Request $request, Collection $presets, array $columns): DataTableData
    {
        $master = $presets->first(function (TanStackTable $preset): bool
        {
            return $preset->getRawOriginal(TanStackTable::NAME) === null;
        });

        if ($selected = $presets->firstWhere(TanStackTable::UUID, $request->input('preset')))
        {
            $master->update([TanStackTable::PRESET_UUID => $selected->getKey()]);
        }

        $state = DataTableData::fromModel($master->{TanStackTable::RELATION_PRESET} ?? $master);

        foreach ([
            TanStackTable::COLUMN_FILTERS,
            TanStackTable::COLUMN_ORDER,
            TanStackTable::COLUMN_VISIBILITY,
            TanStackTable::GLOBAL_FILTER,
            TanStackTable::PAGE_SIZE,
            TanStackTable::SORTING,
        ] as $key)
        {
            if ($request->has($key))
            {
                $value = $request->input($key);

                if (is_string($value) && in_array(
                    $key,
                    [
                        TanStackTable::COLUMN_FILTERS,
                        TanStackTable::COLUMN_ORDER,
                        TanStackTable::COLUMN_VISIBILITY,
                        TanStackTable::SORTING,
                    ],
                    true,
                ))
                {
                    $value = json_decode($value, true) ?? [];
                }

                $state->set($key, $value);
            }
        }

        $state->set(TanStackTable::ROW_SELECTION, []);
        $state->set(TanStackTable::PAGE_SIZE, max(1, min(100, (int) $state->page_size)));
        $columnIds = collect($columns)
            ->pluck('id')
            ->all();
        $state->set(TanStackTable::COLUMN_FILTERS, collect($state->column_filters)
            ->filter(function ($filter) use ($columnIds): bool
            {
                return in_array(Arr::get($filter, 'id'), $columnIds, true);
            })->values()->all());

        $state->set(TanStackTable::SORTING, collect($state->sorting)->filter(function ($sorting) use ($columnIds): bool
        {
            return is_array($sorting) && in_array(Arr::get($sorting, 'id'), $columnIds, true);
        })->map(function ($sorting): array
        {
            return ['desc' => (bool) Arr::get($sorting, 'desc', false), 'id' => $sorting['id']];
        })->values()->all());

        return $state;
    }

    #endregion
}
