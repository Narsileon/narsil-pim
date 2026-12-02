<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Narsil\Base\Models\Forms\AbstractFormCondition;

#endregion

class AttributeGroupElementCondition extends AbstractFormCondition
{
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
    final public const TABLE = 'pim.attribute_group_element_conditions';

    #region • COLUMNS

    /**
     * The name of the "attribute group element uuid" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_GROUP_ELEMENT_UUID = 'attribute_group_element_uuid';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute group element" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUP_ELEMENT = 'attribute_group_element';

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

    #endregion

    #endregion
}
