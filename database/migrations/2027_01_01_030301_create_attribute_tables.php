<?php

declare(strict_types=1);

#region USE

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Narsil\Base\Models\User;
use Narsil\Base\Models\ValidationRule;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeOption;
use Narsil\Pim\Models\Collections\AttributeValidationRule;

#endregion

return new class() extends Migration
{
    #region PUBLIC METHODS

    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable(Attribute::TABLE))
        {
            $this->createAttributesTable();
        }

        if (!Schema::hasTable(AttributeOption::TABLE))
        {
            $this->createAttributeOptionsTable();
        }

        if (!Schema::hasTable(AttributeValidationRule::TABLE))
        {
            $this->createAttributeValidationRuleTable();
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(AttributeValidationRule::TABLE);
        Schema::dropIfExists(AttributeOption::TABLE);
        Schema::dropIfExists(Attribute::TABLE);
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return void
     */
    private function createAttributeOptionsTable(): void
    {
        Schema::create(AttributeOption::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(AttributeOption::UUID)
                ->primary();
            $blueprint
                ->foreignId(AttributeOption::ATTRIBUTE_ID)
                ->constrained(Attribute::TABLE, Attribute::ID)
                ->cascadeOnDelete();
            $blueprint
                ->string(AttributeOption::VALUE);
            $blueprint
                ->jsonb(AttributeOption::LABEL);
            $blueprint
                ->integer(AttributeOption::POSITION)
                ->default(0)
                ->index();
            $blueprint
                ->timestamps();
        });
    }

    /**
     * @return void
     */
    private function createAttributeValidationRuleTable(): void
    {
        Schema::create(AttributeValidationRule::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->uuid(AttributeValidationRule::UUID)
                ->primary();
            $blueprint
                ->foreignId(AttributeValidationRule::ATTRIBUTE_ID)
                ->constrained(Attribute::TABLE, Attribute::ID)
                ->cascadeOnDelete();
            $blueprint
                ->foreignId(AttributeValidationRule::VALIDATION_RULE_ID)
                ->constrained(ValidationRule::TABLE, ValidationRule::ID)
                ->cascadeOnDelete();
        });
    }

    /**
     * @return void
     */
    private function createAttributesTable(): void
    {
        Schema::create(Attribute::TABLE, function (Blueprint $blueprint)
        {
            $blueprint
                ->id(Attribute::ID);
            $blueprint
                ->string(Attribute::HANDLE)
                ->unique();
            $blueprint
                ->string(Attribute::TYPE);
            $blueprint
                ->jsonb(Attribute::LABEL);
            $blueprint
                ->jsonb(Attribute::DESCRIPTION)
                ->nullable();
            $blueprint
                ->jsonb(Attribute::PLACEHOLDER)
                ->nullable();
            $blueprint
                ->string(Attribute::CLASS_NAME)
                ->nullable();
            $blueprint
                ->jsonb(Attribute::SETTINGS)
                ->nullable();
            $blueprint
                ->timestamp(Attribute::CREATED_AT);
            $blueprint
                ->foreignId(Attribute::CREATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
            $blueprint
                ->timestamp(Attribute::UPDATED_AT)
                ->index();
            $blueprint
                ->foreignId(Attribute::UPDATED_BY)
                ->nullable()
                ->constrained(User::TABLE, User::ID)
                ->nullOnDelete();
        });
    }

    #endregion
};
