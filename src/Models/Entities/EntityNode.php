<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Entities;

#region USE

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Narsil\Base\Casts\JsonCast;
use Narsil\Base\Traits\HasTranslations;
use Narsil\Base\Traits\HasUuidPrimaryKey;
use Narsil\Base\Traits\Orderable;
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\TableTabElement;
use Narsil\Pim\Observers\EntityNodeObserver;

#endregion

#[ObservedBy(EntityNodeObserver::class)]
final class EntityNode extends Model
{
    use HasTranslations;
    use HasUuidPrimaryKey;
    use Orderable;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->timestamps = false;

        $this->translatable = [
            self::VALUE,
        ];

        $this->mergeCasts([
            self::VALUE => JsonCast::class,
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
    public const TABLE = 'pim.entity_nodes';

    #region • COLUMNS

    /**
     * The name of the "attribute group element uuid" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_GROUP_ELEMENT_UUID = 'attribute_group_element_uuid';

    /**
     * The name of the "element id" column.
     *
     * @var string
     */
    final public const ELEMENT_ID = 'element_id';

    /**
     * The name of the "element type" column.
     *
     * @var string
     */
    final public const ELEMENT_TYPE = 'element_type';

    /**
     * The name of the "owner uuid" column.
     *
     * @var string
     */
    final public const OWNER_UUID = 'owner_uuid';

    /**
     * The name of the "parent uuid" column.
     *
     * @var string
     */
    final public const PARENT_UUID = 'parent_uuid';

    /**
     * The name of the "path" column.
     *
     * @var string
     */
    final public const PATH = 'path';

    /**
     * The name of the "table tab element uuid" column.
     *
     * @var string
     */
    final public const TABLE_TAB_ELEMENT_UUID = 'table_tab_element_uuid';

    /**
     * The name of the "value" column.
     *
     * @var string
     */
    final public const VALUE = 'value';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute group element" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUP_ELEMENT = 'attribute_group_element';

    /**
     * The name of the "children" relation.
     *
     * @var string
     */
    final public const RELATION_CHILDREN = 'children';

    /**
     * The name of the "element" relation.
     *
     * @var string
     */
    final public const RELATION_ELEMENT = 'element';

    /**
     * The name of the "owner" relation.
     *
     * @var string
     */
    final public const RELATION_OWNER = 'owner';

    /**
     * The name of the "parent" relation.
     *
     * @var string
     */
    final public const RELATION_PARENT = 'parent';

    /**
     * The name of the "relations" relation.
     *
     * @var string
     */
    final public const RELATION_RELATIONS = 'relations';

    /**
     * The name of the "table tab element" relation.
     *
     * @var string
     */
    final public const RELATION_TABLE_TAB_ELEMENT = 'table_tab_element';

    #endregion

    #endregion

    #region PUBLIC METHODS

    #region • RELATIONSHIPS

    /**
     * @return BelongsTo
     */
    final public function attribute_group_element(): BelongsTo
    {
        return $this
            ->belongsTo(
                AttributeGroupElement::class,
                self::ATTRIBUTE_GROUP_ELEMENT_UUID,
                AttributeGroupElement::UUID,
            );
    }

    /**
     * @return HasMany
     */
    final public function children(): HasMany
    {
        return $this
            ->hasMany(
                self::class,
                EntityNode::PARENT_UUID,
                self::UUID,
            )
            ->orderBy(self::POSITION);
    }

    /**
     * @return MorphTo
     */
    final public function element(): MorphTo
    {
        return $this
            ->morphTo(
                self::RELATION_ELEMENT,
                self::ELEMENT_TYPE,
                self::ELEMENT_ID,
            );
    }

    /**
     * @return BelongsTo
     */
    final public function owner(): BelongsTo
    {
        return $this
            ->belongsTo(
                EntityRevision::class,
                self::OWNER_UUID,
                EntityRevision::UUID,
            );
    }

    /**
     * @return BelongsTo
     */
    final public function parent(): BelongsTo
    {
        return $this
            ->belongsTo(
                EntityNode::class,
                self::PARENT_UUID,
                EntityNode::UUID,
            );
    }

    /**
     * @return HasMany
     */
    final public function relations(): HasMany
    {
        return $this
            ->hasMany(
                EntityNodeRelation::class,
                EntityNodeRelation::OWNER_NODE_UUID,
                self::UUID,
            );
    }

    /**
     * @return BelongsTo
     */
    final public function table_tab_element(): BelongsTo
    {
        return $this
            ->belongsTo(
                TableTabElement::class,
                self::TABLE_TAB_ELEMENT_UUID,
                TableTabElement::UUID,
            );
    }

    #endregion

    #endregion

}
