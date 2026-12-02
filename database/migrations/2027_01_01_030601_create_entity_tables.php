<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Narsil\Base\Models\User;
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTabElement;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityNodeRelation;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::table(Entity::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->dropForeign([Entity::DRAFT_REVISION_UUID]);
            $blueprint
                ->dropForeign([Entity::PUBLISHED_REVISION_UUID]);
        });

        Schema::dropIfExists(EntityNodeRelation::TABLE);
        Schema::dropIfExists(EntityNode::TABLE);
        Schema::dropIfExists(EntityRevision::TABLE);
        Schema::dropIfExists(Entity::TABLE);
    }

    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(Entity::TABLE))
        {
            Schema::create(Entity::TABLE, function (Blueprint $blueprint)
            {
                $blueprint
                    ->id(Entity::ID);
                $blueprint
                    ->foreignId(Entity::TABLE_ID)
                    ->constrained(Table::TABLE)
                    ->restrictOnDelete();
                $blueprint
                    ->uuid(Entity::DRAFT_REVISION_UUID)
                    ->nullable();
                $blueprint
                    ->uuid(Entity::PUBLISHED_REVISION_UUID)
                    ->nullable()
                    ->index();
                $blueprint
                    ->index([Entity::TABLE_ID, Entity::ID]);
                $blueprint
                    ->timestamps();
            });
        }

        if (!Schema::hasTable(EntityRevision::TABLE))
        {
            $this->createEntityRevisionsTable();
        }

        if (!Schema::hasTable(EntityNode::TABLE))
        {
            $this->createEntityNodesTable();
        }

        if (!Schema::hasTable(EntityNodeRelation::TABLE))
        {
            $this->createEntityNodeRelationTable();
        }
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return void
     */
    private function createEntityNodeRelationTable(): void
    {
        Schema::create(EntityNodeRelation::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(EntityNodeRelation::UUID)
                ->primary();
            $blueprint
                ->foreignUuid(EntityNodeRelation::OWNER_UUID)
                ->constrained(EntityRevision::TABLE, EntityRevision::UUID)
                ->cascadeOnDelete();
            $blueprint
                ->foreignUuid(EntityNodeRelation::OWNER_NODE_UUID);
            $blueprint
                ->string(EntityNodeRelation::LANGUAGE);
            $blueprint
                ->string(EntityNodeRelation::TARGET_ID);
            $blueprint
                ->string(EntityNodeRelation::TARGET_TYPE);

            $blueprint
                ->index([
                    EntityNodeRelation::TARGET_TYPE,
                    EntityNodeRelation::TARGET_ID,
                ]);
        });

        Schema::table(EntityNodeRelation::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->foreign([
                    EntityNodeRelation::OWNER_NODE_UUID,
                    EntityNodeRelation::OWNER_UUID,
                ])
                ->references([
                    EntityNode::UUID,
                    EntityNode::OWNER_UUID,
                ])
                ->on(EntityNode::TABLE)
                ->cascadeOnDelete();
        });
    }

    /**
     * @return void
     */
    private function createEntityNodesTable(): void
    {
        Schema::create(EntityNode::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(EntityNode::UUID)
                ->primary();
            $blueprint
                ->foreignUuid(EntityNode::OWNER_UUID)
                ->constrained(EntityRevision::TABLE, EntityRevision::UUID)
                ->cascadeOnDelete();
            $blueprint
                ->uuid(EntityNode::PARENT_UUID)
                ->nullable();
            $blueprint
                ->nullableUuidMorphs(EntityNode::RELATION_ELEMENT);
            $blueprint
                ->foreignUuid(EntityNode::ATTRIBUTE_GROUP_ELEMENT_UUID)
                ->nullable()
                ->constrained(AttributeGroupElement::TABLE, AttributeGroupElement::UUID)
                ->restrictOnDelete();
            $blueprint
                ->foreignUuid(EntityNode::TABLE_TAB_ELEMENT_UUID)
                ->nullable()
                ->constrained(TableTabElement::TABLE, TableTabElement::UUID)
                ->restrictOnDelete();
            $blueprint
                ->integer(EntityNode::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->string(EntityNode::PATH)
                ->nullable();
            $blueprint
                ->jsonb(EntityNode::VALUE)
                ->nullable();
        });

        Schema::table(EntityNode::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->unique([
                    EntityNode::UUID,
                    EntityNode::OWNER_UUID,
                ]);
            $blueprint
                ->foreign([
                    EntityNode::PARENT_UUID,
                    EntityNode::OWNER_UUID,
                ])
                ->references([
                    EntityNode::UUID,
                    EntityNode::OWNER_UUID,
                ])
                ->on(EntityNode::TABLE)
                ->cascadeOnDelete();
        });
    }

    /**
     * @return void
     */
    private function createEntityRevisionsTable(): void
    {
        Schema::create(EntityRevision::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(EntityRevision::UUID)
                ->primary();
            $blueprint
                ->foreignId(EntityRevision::ENTITY_ID)
                ->constrained(Entity::TABLE)
                ->cascadeOnDelete();
            $blueprint
                ->foreignId(EntityRevision::TABLE_ID)
                ->constrained(Table::TABLE)
                ->restrictOnDelete();
            $blueprint
                ->integer(EntityRevision::REVISION);
            $blueprint
                ->jsonb(EntityRevision::TITLE);
            $blueprint
                ->dateTime(EntityRevision::PUBLISHED_FROM)
                ->nullable()
                ->index();
            $blueprint
                ->dateTime(EntityRevision::PUBLISHED_TO)
                ->nullable()
                ->index();
            $blueprint
                ->timestamps();
            $blueprint
                ->foreignId(EntityRevision::CREATED_BY)
                ->nullable()
                ->constrained(User::TABLE)
                ->nullOnDelete();
            $blueprint
                ->foreignId(EntityRevision::UPDATED_BY)
                ->nullable()
                ->constrained(User::TABLE)
                ->nullOnDelete();
        });

        Schema::table(EntityRevision::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->unique([
                    EntityRevision::ENTITY_ID,
                    EntityRevision::REVISION,
                ]);
        });

        Schema::table(Entity::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->foreign(Entity::DRAFT_REVISION_UUID)
                ->references(EntityRevision::UUID)
                ->on(EntityRevision::TABLE)
                ->nullOnDelete();
            $blueprint
                ->foreign(Entity::PUBLISHED_REVISION_UUID)
                ->references(EntityRevision::UUID)
                ->on(EntityRevision::TABLE)
                ->nullOnDelete();
        });
    }

    #endregion
};
