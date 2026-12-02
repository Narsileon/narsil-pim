<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Narsil\Base\Models\Forms\AbstractFormSection;
use Narsil\Pim\Database\Factories\TableTabFactory;

#endregion

#[UseFactory(TableTabFactory::class)]
class TableTab extends AbstractFormSection
{
    use HasFactory;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->touches = [
            self::RELATION_TABLE,
        ];

        $this->translatable = [
            self::LABEL,
        ];

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'pim.table_tabs';

    #region • COLUMNS

    /**
     * The name of the "table id" column.
     *
     * @var string
     */
    final public const TABLE_ID = 'table_id';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute groups" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUPS = 'attribute_groups';

    /**
     * The name of the "attributes" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTES = 'attributes';

    /**
     * The name of the "table" relation.
     *
     * @var string
     */
    final public const RELATION_TABLE = 'table';

    #endregion

    #endregion

    #region PUBLIC METHODS

    #region • RELATIONSHIPS

    /**
     * @return MorphToMany
     */
    final public function attribute_groups(): MorphToMany
    {
        return $this
            ->morphedByMany(
                AttributeGroup::class,
                TableTabElement::RELATION_BASE,
                TableTabElement::TABLE,
                TableTabElement::OWNER_UUID,
                TableTabElement::BASE_ID,
            )
            ->using(TableTabElement::class);
    }

    /**
     * @return MorphToMany
     */
    final public function attributes(): MorphToMany
    {
        return $this
            ->morphedByMany(
                Attribute::class,
                TableTabElement::RELATION_BASE,
                TableTabElement::TABLE,
                TableTabElement::OWNER_UUID,
                TableTabElement::BASE_ID,
            )
            ->using(TableTabElement::class);
    }

    /**
     * @return HasMany
     */
    final public function elements(): HasMany
    {
        return $this
            ->hasMany(
                TableTabElement::class,
                TableTabElement::OWNER_UUID,
                self::UUID,
            )
            ->orderBy(TableTabElement::POSITION);
    }

    /**
     * @return BelongsTo
     */
    final public function table(): BelongsTo
    {
        return $this
            ->belongsTo(
                Table::class,
                self::TABLE_ID,
                Table::ID,
            );
    }

    #endregion

    #endregion
}
