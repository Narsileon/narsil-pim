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
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\AttributeGroupElementCondition;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(AttributeGroup::TABLE))
        {
            $this->createAttributeGroupsTable();
        }

        if (!Schema::hasTable(AttributeGroupElement::TABLE))
        {
            $this->createAttributeGroupElementTable();
        }

        if (!Schema::hasTable(AttributeGroupElementCondition::TABLE))
        {
            $this->createAttributeGroupElementConditionsTable();
        }

    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(AttributeGroupElementCondition::TABLE);
        Schema::dropIfExists(AttributeGroupElement::TABLE);
        Schema::dropIfExists(AttributeGroup::TABLE);
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return void
     */
    private function createAttributeGroupElementConditionsTable(): void
    {
        Schema::create(AttributeGroupElementCondition::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(AttributeGroupElementCondition::UUID)
                ->primary();
            $blueprint
                ->foreignUuid(AttributeGroupElementCondition::ATTRIBUTE_GROUP_ELEMENT_UUID)
                ->constrained(AttributeGroupElement::TABLE, AttributeGroupElement::UUID)
                ->cascadeOnDelete();
            $blueprint
                ->integer(AttributeGroupElementCondition::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->string(AttributeGroupElementCondition::HANDLE);
            $blueprint
                ->enum(AttributeGroupElementCondition::OPERATOR, OperatorEnum::values())
                ->default(OperatorEnum::EQUALS);
            $blueprint
                ->string(AttributeGroupElementCondition::VALUE);
        });
    }

    /**
     * @return void
     */
    private function createAttributeGroupElementTable(): void
    {
        Schema::create(AttributeGroupElement::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(AttributeGroupElement::UUID)
                ->primary();
            $blueprint
                ->foreignId(AttributeGroupElement::OWNER_ID)
                ->constrained(AttributeGroup::TABLE, AttributeGroup::ID)
                ->cascadeOnDelete();
            $blueprint
                ->morphs(AttributeGroupElement::RELATION_BASE);
            $blueprint
                ->foreignId(AttributeGroupElement::ATTRIBUTE_GROUP_ID)
                ->nullable()
                ->constrained(AttributeGroup::TABLE, AttributeGroup::ID)
                ->cascadeOnDelete();
            $blueprint
                ->foreignId(AttributeGroupElement::ATTRIBUTE_ID)
                ->nullable()
                ->constrained(Attribute::TABLE, Attribute::ID)
                ->cascadeOnDelete();
            $blueprint
                ->string(AttributeGroupElement::HANDLE);
            $blueprint
                ->jsonb(AttributeGroupElement::LABEL);
            $blueprint
                ->jsonb(AttributeGroupElement::DESCRIPTION)
                ->nullable();
            $blueprint
                ->boolean(AttributeGroupElement::REQUIRED)
                ->default(false);
            $blueprint
                ->boolean(AttributeGroupElement::TRANSLATABLE)
                ->default(false);
            $blueprint
                ->integer(AttributeGroupElement::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->smallInteger(AttributeGroupElement::WIDTH)
                ->default(100);
        });
    }

    /**
     * @return void
     */
    private function createAttributeGroupsTable(): void
    {
        Schema::create(AttributeGroup::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->id(AttributeGroup::ID);
            $blueprint
                ->string(AttributeGroup::HANDLE)
                ->unique();
            $blueprint
                ->jsonb(AttributeGroup::LABEL);
            $blueprint
                ->boolean(AttributeGroup::COLLAPSIBLE)
                ->default(false);
            $blueprint
                ->boolean(AttributeGroup::VIRTUAL)
                ->default(false);
            $blueprint
                ->timestamp(AttributeGroup::CREATED_AT);
            $blueprint
                ->foreignId(AttributeGroup::CREATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
            $blueprint
                ->timestamp(AttributeGroup::UPDATED_AT)
                ->index();
            $blueprint
                ->foreignId(AttributeGroup::UPDATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
        });
    }

    #endregion
};
