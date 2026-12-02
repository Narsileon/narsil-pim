<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute as EloquentAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Narsil\Base\Models\Forms\AbstractInputGroup;
use Narsil\Pim\Database\Factories\AttributeGroupFactory;
use Narsil\Pim\Policies\AttributeGroupPolicy;

#endregion

#[UseFactory(AttributeGroupFactory::class)]
#[UsePolicy(AttributeGroupPolicy::class)]
class AttributeGroup extends AbstractInputGroup
{
    use HasFactory;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'pim.attribute_groups';

    #region • COLUMNS

    /**
     * The name of the "collapsible" column.
     *
     * @var string
     */
    final public const COLLAPSIBLE = 'collapsible';

    /**
     * The name of the "virtual" column.
     *
     * @var string
     */
    final public const VIRTUAL = 'virtual';

    #endregion

    #region • COUNTS

    /**
     * The name of the "attribute groups" count.
     *
     * @var string
     */
    final public const COUNT_ATTRIBUTE_GROUPS = 'attribute_groups_count';

    /**
     * The name of the "attributes" count.
     *
     * @var string
     */
    final public const COUNT_ATTRIBUTES = 'attributes_count';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute group elements" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUP_ELEMENTS = 'attribute_group_elements';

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
     * The name of the "table tab elements" relation.
     *
     * @var string
     */
    final public const RELATION_TABLE_TAB_ELEMENTS = 'table_tab_elements';

    #endregion

    #endregion

    #region PUBLIC METHODS

    #region • RELATIONSHIPS

    /**
     * @return MorphMany
     */
    final public function attribute_group_elements(): MorphMany
    {
        return $this->morphMany(
            AttributeGroupElement::class,
            AttributeGroupElement::RELATION_BASE,
            AttributeGroupElement::BASE_TYPE,
            AttributeGroupElement::BASE_ID,
            self::ID
        );
    }

    /**
     * @return MorphToMany
     */
    final public function attribute_groups(): MorphToMany
    {
        return $this
            ->morphedByMany(
                AttributeGroup::class,
                AttributeGroupElement::RELATION_BASE,
                AttributeGroupElement::TABLE,
                AttributeGroupElement::OWNER_ID,
                AttributeGroupElement::BASE_ID,
            )
            ->using(AttributeGroupElement::class);
    }

    /**
     * @return MorphToMany
     */
    final public function attributes(): MorphToMany
    {
        return $this
            ->morphedByMany(
                Attribute::class,
                AttributeGroupElement::RELATION_BASE,
                AttributeGroupElement::TABLE,
                AttributeGroupElement::OWNER_ID,
                AttributeGroupElement::BASE_ID,
            )
            ->using(AttributeGroupElement::class);
    }

    /**
     * @return HasMany
     */
    final public function elements(): HasMany
    {
        return $this
            ->hasMany(
                AttributeGroupElement::class,
                AttributeGroupElement::OWNER_ID,
                self::ID,
            )
            ->orderBy(AttributeGroupElement::POSITION);
    }

    /**
     * @return MorphMany
     */
    final public function table_tab_elements(): MorphMany
    {
        return $this->morphMany(
            TableTabElement::class,
            TableTabElement::RELATION_BASE,
            TableTabElement::BASE_TYPE,
            TableTabElement::BASE_ID,
            self::ID
        );
    }

    #endregion

    #endregion

    #region PROTECTED METHODS

    #region • ACCESSORS

    /**
     * @return string
     */
    protected function icon(): EloquentAttribute
    {
        return EloquentAttribute::make(
            get: function ()
            {
                return 'fa-solid-list-squares';
            },
        );
    }

    #endregion

    #endregion
}
