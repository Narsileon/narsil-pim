<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Observers\AttributeGroupElementObserver;

#endregion

#[ObservedBy(AttributeGroupElementObserver::class)]
class AttributeGroupElement extends AbstractFormElement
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
    final public const TABLE = 'pim.attribute_group_element';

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
     * The name of the "owner id" column.
     *
     * @var string
     */
    final public const OWNER_ID = 'owner_id';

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
     * {@inheritDoc}
     */
    final public function conditions(): HasMany
    {
        return $this
            ->hasMany(
                AttributeGroupElementCondition::class,
                AttributeGroupElementCondition::ATTRIBUTE_GROUP_ELEMENT_UUID,
                self::UUID,
            )
            ->orderBy(AttributeGroupElementCondition::POSITION);
    }

    /**
     * {@inheritDoc}
     */
    final public function owner(): BelongsTo
    {
        return $this
            ->belongsTo(
                AttributeGroup::class,
                self::OWNER_ID,
                AttributeGroup::ID,
            );
    }

    #endregion

    #endregion
}
