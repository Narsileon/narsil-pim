<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Controllers\Entities;

#region USE

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Enums\RequestMethodEnum;
use Narsil\Base\Models\User;
use Narsil\Base\Services\ModelService;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Forms\EntityForm;
use Narsil\Pim\Contracts\Requests\EntityFormRequest;
use Narsil\Pim\Http\Resources\Entities\EntityFormResource;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\Entities\EntityIndexService;
use Narsil\Pim\Services\Entities\EntityService;

#endregion

final class EntityController
{
    #region PUBLIC METHODS

    /**
     * @param Table $pimTable
     *
     * @return View
     */
    public function create(Table $pimTable): View
    {
        Gate::authorize(AbilityEnum::CREATE, Entity::class);

        return $this->form($pimTable);
    }

    /**
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function destroy(Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::DELETE, $entity);
        $entity->delete();

        return redirect()->route('entities.index', ['pimTable' => $pimTable->{Table::HANDLE}]);
    }

    /**
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return View
     */
    public function edit(Table $pimTable, Entity $entity): View
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::UPDATE, $entity);

        return $this->form($pimTable, $entity);
    }

    /**
     * @param Request $request
     * @param Table $pimTable
     *
     * @return View
     */
    public function index(Request $request, Table $pimTable): View
    {
        Gate::authorize(AbilityEnum::VIEW_ANY, Entity::class);

        return view('narsil::pages.resources.index', [
            'collection' => app(EntityIndexService::class)->data($request, $pimTable),
            'description' => '',
            'title' => $pimTable->{Table::PLURAL},
        ]);
    }

    /**
     * @param Request $request
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function publish(Request $request, Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::UPDATE, $entity);
        $data = $request->validate([EntityRevision::REVISION => [FormRule::NULLABLE, FormRule::UUID]]);
        app(EntityService::class)->publish($entity, $data[EntityRevision::REVISION] ?? null);

        return back();
    }

    /**
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function replicate(Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::UPDATE, $entity);
        Gate::authorize(AbilityEnum::CREATE, Entity::class);
        $copy = app(EntityService::class)->replicate($entity);

        return redirect()
            ->route('entities.edit', ['pimTable' => $pimTable->{Table::HANDLE}, 'entity' => $copy->getKey()]);
    }

    /**
     * @param Request $request
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function restore(Request $request, Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::UPDATE, $entity);
        $data = $request->validate([EntityRevision::REVISION => [FormRule::REQUIRED, FormRule::UUID]]);
        app(EntityService::class)->restore($entity, $data[EntityRevision::REVISION]);

        return back();
    }

    /**
     * @param EntityFormRequest $request
     * @param Table $pimTable
     *
     * @return RedirectResponse
     */
    public function store(EntityFormRequest $request, Table $pimTable): RedirectResponse
    {
        $entity = app(EntityService::class)->create($pimTable, $request->validated());

        if ($request->boolean('published'))
        {
            app(EntityService::class)->publish($entity);
        }

        return redirect()
            ->route('entities.edit', ['pimTable' => $pimTable->{Table::HANDLE}, 'entity' => $entity->getKey()]);
    }

    /**
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function unpublish(Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        Gate::authorize(AbilityEnum::UPDATE, $entity);
        app(EntityService::class)->unpublish($entity);

        return back();
    }

    /**
     * @param EntityFormRequest $request
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return RedirectResponse
     */
    public function update(EntityFormRequest $request, Table $pimTable, Entity $entity): RedirectResponse
    {
        $this->check($pimTable, $entity);
        $service = app(EntityService::class);
        $revision = $service->save($entity, $request->validated());

        if ($request->boolean('published'))
        {
            $service->publish($entity, $revision->getKey());
        }

        return back()->with('success', trans('narsil::ui.update'));
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Table $pimTable
     * @param Entity $entity
     *
     * @return void
     */
    private function check(Table $pimTable, Entity $entity): void
    {
        abort_unless((string) $entity->{Entity::TABLE_ID} === (string) $pimTable->getKey(), 404);
    }

    /**
     * @param Table $pimTable
     * @param Entity|null $entity
     *
     * @return View
     */
    private function form(Table $pimTable, ?Entity $entity = null): View
    {
        $parameters = ['pimTable' => $pimTable->{Table::HANDLE}];
        $route = 'entities.store';
        $method = RequestMethodEnum::POST->value;
        $data = [];
        $revisions = [];
        $restoreUrl = '';

        if ($entity)
        {
            $parameters['entity'] = $entity->getKey();
            $route = 'entities.update';
            $method = RequestMethodEnum::PATCH->value;
            $data = new EntityFormResource($entity)->toArray(request());
            $restoreUrl = route('entities.restore', $parameters);
            $revisions = $entity->revisions()
                ->with(EntityRevision::RELATION_CREATOR)
                ->where(EntityRevision::REVISION, '>', 0)
                ->get()
                ->map(function (EntityRevision $revision) use ($entity): array
                {
                    return [
                        EntityRevision::UUID => $revision->getKey(),
                        'number' => $revision->{EntityRevision::REVISION},
                        'createdAt' => $revision->{EntityRevision::CREATED_AT}?->format('d/m/Y H:i'),
                        'creator' => $revision->{EntityRevision::RELATION_CREATOR}?->{User::NAME},
                        'published' => $revision->getKey() === $entity->{Entity::PUBLISHED_REVISION_UUID},
                        'formId' => 'entity-restore-' . $revision->getKey(),
                        'label' => trans('narsil::ui.restore'),
                    ];
                })->all();
        }
        $form = app(EntityForm::class, ['pimTable' => $pimTable, 'model' => $entity])
            ->action(route($route, $parameters))
            ->method($method)
            ->routes([
                'index' => 'entities.index',
                'create' => 'entities.create',
                'edit' => 'entities.edit',
                'destroy' => 'entities.destroy',
                'replicate' => 'entities.replicate',
                'unpublish' => 'entities.unpublish',
                'parameter' => 'entity',
                'parameters' => ['pimTable' => $pimTable->{Table::HANDLE}],
            ])->enctype('multipart/form-data');

        return view(
            'narsil-pim::pages.entity-form',
            [
                'title' => $pimTable->{Table::SINGULAR},
                'description' => '',
                'form' => $form,
                'data' => $data,
                'restoreUrl' => $restoreUrl,
                'revisions' => $revisions,
                'revisionColumns' => [
                    ModelService::getModelLabel(EntityRevision::TABLE),
                    trans('narsil::validation.attributes.created_at'),
                    trans('narsil::validation.attributes.created_by'),
                ],
            ],
        );
    }

    #endregion
}
