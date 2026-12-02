<?php

declare(strict_types=1);

namespace Narsil\Pim;

#region USE

use Illuminate\Console\Scheduling\Schedule;
use Narsil\Base\Contracts\Menu;
use Narsil\Base\Contracts\Menus\Home;
use Narsil\Base\Narsil;
use Narsil\Base\Support\MenuItem;
use Narsil\Pim\Contracts\Actions\AttributeGroups\ReplicateAttributeGroup;
use Narsil\Pim\Contracts\Actions\AttributeGroups\SyncAttributeGroupElements;
use Narsil\Pim\Contracts\Actions\Attributes\ReplicateAttribute;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeOptions;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeValidationRules;
use Narsil\Pim\Contracts\Actions\Elements\SyncElementConditions;
use Narsil\Pim\Contracts\Actions\Entities\CreateEntityRevision;
use Narsil\Pim\Contracts\Actions\Entities\ReplicateEntityRevision;
use Narsil\Pim\Contracts\Actions\Entities\SyncEntityNodes;
use Narsil\Pim\Contracts\Actions\Tables\ReplicateTable;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabElements;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabs;
use Narsil\Pim\Contracts\Forms\AttributeForm;
use Narsil\Pim\Contracts\Forms\AttributeGroupElementForm;
use Narsil\Pim\Contracts\Forms\AttributeGroupForm;
use Narsil\Pim\Contracts\Forms\ConditionForm;
use Narsil\Pim\Contracts\Forms\EntityForm;
use Narsil\Pim\Contracts\Forms\TableForm;
use Narsil\Pim\Contracts\Forms\TableTabElementForm;
use Narsil\Pim\Contracts\Forms\TableTabForm;
use Narsil\Pim\Contracts\Menus\PimSidebar;
use Narsil\Pim\Contracts\Requests\AttributeFormRequest;
use Narsil\Pim\Contracts\Requests\AttributeGroupFormRequest;
use Narsil\Pim\Contracts\Requests\DashboardRequest;
use Narsil\Pim\Contracts\Requests\EntityFormRequest;
use Narsil\Pim\Contracts\Requests\TableFormRequest;
use Narsil\Pim\Contracts\Resources\EntityContentResource;
use Narsil\Pim\Definitions\AttributeDefinition;
use Narsil\Pim\Definitions\AttributeGroupDefinition;
use Narsil\Pim\Definitions\EntityDefinition;
use Narsil\Pim\Definitions\TableDefinition;
use Narsil\Pim\Http\Data\Forms\Inputs\CollectionInputData;
use Narsil\Pim\Http\Data\Forms\Inputs\EntityInputData;
use Narsil\Pim\Implementations\Actions\AttributeGroups\ReplicateAttributeGroup as ReplicateAttributeGroupImplementation;
use Narsil\Pim\Implementations\Actions\AttributeGroups\SyncAttributeGroupElements as SyncAttributeGroupElementsImplementation;
use Narsil\Pim\Implementations\Actions\Attributes\ReplicateAttribute as ReplicateAttributeImplementation;
use Narsil\Pim\Implementations\Actions\Attributes\SyncAttributeOptions as SyncAttributeOptionsImplementation;
use Narsil\Pim\Implementations\Actions\Attributes\SyncAttributeValidationRules as SyncAttributeValidationRulesImplementation;
use Narsil\Pim\Implementations\Actions\Elements\SyncElementConditions as SyncElementConditionsImplementation;
use Narsil\Pim\Implementations\Actions\Entities\CreateEntityRevision as CreateEntityRevisionImplementation;
use Narsil\Pim\Implementations\Actions\Entities\ReplicateEntityRevision as ReplicateEntityRevisionImplementation;
use Narsil\Pim\Implementations\Actions\Entities\SyncEntityNodes as SyncEntityNodesImplementation;
use Narsil\Pim\Implementations\Actions\Tables\ReplicateTable as ReplicateTableImplementation;
use Narsil\Pim\Implementations\Actions\Tables\SyncTableTabElements as SyncTableTabElementsImplementation;
use Narsil\Pim\Implementations\Actions\Tables\SyncTableTabs as SyncTableTabsImplementation;
use Narsil\Pim\Implementations\Forms\AttributeForm as AttributeFormImplementation;
use Narsil\Pim\Implementations\Forms\AttributeGroupElementForm as AttributeGroupElementFormImplementation;
use Narsil\Pim\Implementations\Forms\AttributeGroupForm as AttributeGroupFormImplementation;
use Narsil\Pim\Implementations\Forms\ConditionForm as ConditionFormImplementation;
use Narsil\Pim\Implementations\Forms\EntityForm as EntityFormImplementation;
use Narsil\Pim\Implementations\Forms\TableForm as TableFormImplementation;
use Narsil\Pim\Implementations\Forms\TableTabElementForm as TableTabElementFormImplementation;
use Narsil\Pim\Implementations\Forms\TableTabForm as TableTabFormImplementation;
use Narsil\Pim\Implementations\Menus\PimSidebar as PimSidebarImplementation;
use Narsil\Pim\Implementations\Requests\AttributeFormRequest as AttributeFormRequestImplementation;
use Narsil\Pim\Implementations\Requests\AttributeGroupFormRequest as AttributeGroupFormRequestImplementation;
use Narsil\Pim\Implementations\Requests\DashboardRequest as DashboardRequestImplementation;
use Narsil\Pim\Implementations\Requests\EntityFormRequest as EntityFormRequestImplementation;
use Narsil\Pim\Implementations\Requests\TableFormRequest as TableFormRequestImplementation;
use Narsil\Pim\Implementations\Resources\EntityContentResource as EntityContentResourceImplementation;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Collections\TableTabElement;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Providers\MigrationServiceProvider;
use Narsil\Pim\Providers\PimServiceProvider;
use Narsil\Pim\Providers\RouteServiceProvider;
use Narsil\Pim\Providers\TranslationServiceProvider;
use Narsil\Pim\Providers\ViewServiceProvider;
use Narsil\Pim\Services\Entities\EntityService;

#endregion

final class ServiceProvider extends PimServiceProvider
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function boot(): void
    {
        $this->app->afterResolving(Home::class, function (Home $menu): void
        {
            $menu->extend(function (Menu $menu): void
            {
                $menu->add(new MenuItem('pim')->icon('fa-solid-database')->label('PIM')->route('pim.home'));
            });
        });
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule): void
        {
            $schedule->call(function (): void
            {
                app(EntityService::class)->scheduled();
            })->name('pim:publish-entities')->everyMinute()->withoutOverlapping();
        });
    }

    /**
     * {@inheritDoc}
     */
    public function register(): void
    {
        $this->registerDefaults();

        $this->app->register(MigrationServiceProvider::class);
        $this->app->register(TranslationServiceProvider::class);
        $this->app->register(RouteServiceProvider::class);
        $this->app->register(ViewServiceProvider::class);
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @return void
     */
    protected function registerDefaults(): void
    {
        $narsil = $this->app->make(Narsil::class);

        $narsil
            ->action(CreateEntityRevision::class, CreateEntityRevisionImplementation::class)
            ->action(ReplicateAttribute::class, ReplicateAttributeImplementation::class)
            ->action(ReplicateAttributeGroup::class, ReplicateAttributeGroupImplementation::class)
            ->action(ReplicateEntityRevision::class, ReplicateEntityRevisionImplementation::class)
            ->action(ReplicateTable::class, ReplicateTableImplementation::class)
            ->action(SyncAttributeGroupElements::class, SyncAttributeGroupElementsImplementation::class)
            ->action(SyncAttributeOptions::class, SyncAttributeOptionsImplementation::class)
            ->action(SyncAttributeValidationRules::class, SyncAttributeValidationRulesImplementation::class)
            ->action(SyncElementConditions::class, SyncElementConditionsImplementation::class)
            ->action(SyncEntityNodes::class, SyncEntityNodesImplementation::class)
            ->action(SyncTableTabElements::class, SyncTableTabElementsImplementation::class)
            ->action(SyncTableTabs::class, SyncTableTabsImplementation::class)
            ->field(CollectionInputData::TYPE, CollectionInputData::class, icon: 'fa-solid-database')
            ->field(EntityInputData::TYPE, EntityInputData::class, icon: 'fa-solid-sitemap')
            ->fieldComponent(CollectionInputData::TYPE, 'narsil-pim::blocks.input.input-collection')
            ->fieldComponent(EntityInputData::TYPE, 'narsil-pim::blocks.input.input-entity')
            ->form(AttributeForm::class, AttributeFormImplementation::class)
            ->form(AttributeGroupElementForm::class, AttributeGroupElementFormImplementation::class)
            ->form(AttributeGroupForm::class, AttributeGroupFormImplementation::class)
            ->form(ConditionForm::class, ConditionFormImplementation::class)
            ->form(EntityForm::class, EntityFormImplementation::class)
            ->form(TableForm::class, TableFormImplementation::class)
            ->form(TableTabElementForm::class, TableTabElementFormImplementation::class)
            ->form(TableTabForm::class, TableTabFormImplementation::class)
            ->menu(PimSidebar::class, PimSidebarImplementation::class)
            ->modelDefinition(Attribute::class, AttributeDefinition::class)
            ->modelDefinition(AttributeGroup::class, AttributeGroupDefinition::class)
            ->modelDefinition(Entity::class, EntityDefinition::class)
            ->modelDefinition(Table::class, TableDefinition::class)
            ->morph(AttributeGroupElement::class, AttributeGroupElement::TABLE)
            ->morph(Entity::class, Entity::TABLE)
            ->morph(EntityRevision::class, EntityRevision::TABLE)
            ->morph(Table::class, Table::TABLE)
            ->morph(TableTab::class, TableTab::TABLE)
            ->morph(TableTabElement::class, TableTabElement::TABLE)
            ->relation(CollectionInputData::TYPE)
            ->relation(EntityInputData::TYPE)
            ->request(AttributeFormRequest::class, AttributeFormRequestImplementation::class)
            ->request(AttributeGroupFormRequest::class, AttributeGroupFormRequestImplementation::class)
            ->request(DashboardRequest::class, DashboardRequestImplementation::class)
            ->request(EntityFormRequest::class, EntityFormRequestImplementation::class)
            ->request(TableFormRequest::class, TableFormRequestImplementation::class)
            ->resource(EntityContentResource::class, EntityContentResourceImplementation::class);
    }

    #endregion
}
