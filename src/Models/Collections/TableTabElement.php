<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Observers\TableTabElementObserver;

#endregion

#[ObservedBy(TableTabElementObserver::class)]
class TableTabElement extends AbstractFormElement
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->timestamps = false;

        $this->translatable = [
            self::DESCRIPTION,
            self::LABEL,
        ];

        $this->with = [
            self::RELATION_BASE,
            self::RELATION_CONDITIONS,
        ];

        $this->mergeAppends([
            self::ATTRIBUTE_ICON,
            self::ATTRIBUTE_IDENTIFIER,
        ]);

        $this->mergeCasts([
            self::TRANSLATABLE => 'boolean',
            self::REQUIRED => 'boolean',
        ]);

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'pim.table_tab_element';

    #region • COLUMNS

    /**
     * The name of the "attribute group id" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_GROUP_ID = 'attribute_group_id';

    /**
     * The name of the "attribute id" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_ID = 'attribute_id';

    /**
     * The name of the "owner uuid" column.
     *
     * @var string
     */
    final public const OWNER_UUID = 'owner_uuid';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute group" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUP = 'attribute_group';

    /**
     * The name of the "attribute" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE = 'attribute';

    #endregion

    #endregion

    #region PUBLIC METHODS

    #region • RELATIONSHIPS

    /**
     * @return BelongsTo
     */
    final public function attribute_group(): BelongsTo
    {
        return $this
            ->belongsTo(
                AttributeGroup::class,
                self::ATTRIBUTE_GROUP_ID,
                AttributeGroup::ID,
            );
    }

    /**
     * @return BelongsTo
     */
    final public function attribute(): BelongsTo
    {
        return $this
            ->belongsTo(
                Attribute::class,
                self::ATTRIBUTE_ID,
                Attribute::ID,
            );
    }

    /**
     * {@inheritDoc}
     */
    final public function conditions(): HasMany
    {
        return $this
            ->hasMany(
                TableTabElementCondition::class,
                TableTabElementCondition::TABLE_TAB_ELEMENT_UUID,
                self::UUID,
            )
            ->orderBy(TableTabElementCondition::POSITION);
    }

    /**
     * {@inheritDoc}
     */
    final public function owner(): BelongsTo
    {
        return $this
            ->belongsTo(
                TableTab::class,
                self::OWNER_UUID,
                TableTab::UUID,
            );
    }

    #endregion

    #endregion
}
