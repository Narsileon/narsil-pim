<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Narsil\Base\Enums\OperatorEnum;
use Narsil\Base\Models\User;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Collections\TableTabElement;
use Narsil\Pim\Models\Collections\TableTabElementCondition;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(Table::TABLE))
        {
            $this->createTablesTable();
        }

        if (!Schema::hasTable(TableTab::TABLE))
        {
            $this->createTableTabsTable();
        }

        if (!Schema::hasTable(TableTabElement::TABLE))
        {
            $this->createTableTabElementsTable();
        }

        if (!Schema::hasTable(TableTabElementCondition::TABLE))
        {
            $this->createTableTabElementConditionsTable();
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(TableTabElementCondition::TABLE);
        Schema::dropIfExists(TableTabElement::TABLE);
        Schema::dropIfExists(TableTab::TABLE);
        Schema::dropIfExists(Table::TABLE);
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return void
     */
    private function createTableTabElementConditionsTable(): void
    {
        Schema::create(TableTabElementCondition::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(TableTabElementCondition::UUID)
                ->primary();
            $blueprint
                ->foreignUuid(TableTabElementCondition::TABLE_TAB_ELEMENT_UUID)
                ->constrained(TableTabElement::TABLE, TableTabElement::UUID)
                ->cascadeOnDelete();
            $blueprint
                ->integer(TableTabElementCondition::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->string(TableTabElementCondition::HANDLE);
            $blueprint
                ->enum(TableTabElementCondition::OPERATOR, OperatorEnum::values())
                ->default(OperatorEnum::EQUALS);
            $blueprint
                ->string(TableTabElementCondition::VALUE);
        });
    }

    /**
     * @return void
     */
    private function createTableTabElementsTable(): void
    {
        Schema::create(TableTabElement::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(TableTabElement::UUID)
                ->primary();
            $blueprint
                ->foreignUuid(TableTabElement::OWNER_UUID)
                ->constrained(TableTab::TABLE, TableTab::UUID)
                ->cascadeOnDelete();
            $blueprint
                ->morphs(TableTabElement::RELATION_BASE);
            $blueprint
                ->foreignId(TableTabElement::ATTRIBUTE_GROUP_ID)
                ->nullable()
                ->constrained(AttributeGroup::TABLE, AttributeGroup::ID)
                ->cascadeOnDelete();
            $blueprint
                ->foreignId(TableTabElement::ATTRIBUTE_ID)
                ->nullable()
                ->constrained(Attribute::TABLE, Attribute::ID)
                ->cascadeOnDelete();
            $blueprint
                ->string(TableTabElement::HANDLE);
            $blueprint
                ->jsonb(TableTabElement::LABEL);
            $blueprint
                ->jsonb(TableTabElement::DESCRIPTION)
                ->nullable();
            $blueprint
                ->boolean(TableTabElement::REQUIRED)
                ->default(false);
            $blueprint
                ->boolean(TableTabElement::TRANSLATABLE)
                ->default(false);
            $blueprint
                ->integer(TableTabElement::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->smallInteger(TableTabElement::WIDTH)
                ->default(100);
        });
    }

    /**
     * @return void
     */
    private function createTableTabsTable(): void
    {
        Schema::create(TableTab::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(TableTab::UUID)
                ->primary();
            $blueprint
                ->foreignId(TableTab::TABLE_ID)
                ->constrained(Table::TABLE, Table::ID)
                ->cascadeOnDelete();
            $blueprint
                ->string(TableTab::HANDLE);
            $blueprint
                ->jsonb(TableTab::LABEL);
            $blueprint
                ->integer(TableTab::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->timestamps();
        });
    }

    /**
     * @return void
     */
    private function createTablesTable(): void
    {
        Schema::create(Table::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->id(Table::ID);
            $blueprint
                ->string(Table::HANDLE)
                ->unique();
            $blueprint
                ->string(Table::ICON)
                ->nullable();
            $blueprint
                ->jsonb(Table::SINGULAR);
            $blueprint
                ->jsonb(Table::PLURAL);
            $blueprint
                ->timestamp(Table::CREATED_AT);
            $blueprint
                ->foreignId(Table::CREATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
            $blueprint
                ->timestamp(Table::UPDATED_AT)
                ->index();
            $blueprint
                ->foreignId(Table::UPDATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
        });
    }

    #endregion
};
