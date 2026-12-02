<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Narsil\Base\Models\Forms\AbstractFormCondition;

#endregion

class TableTabElementCondition extends AbstractFormCondition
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
    final public const TABLE = 'pim.table_tab_element_conditions';

    #region • COLUMNS

    /**
     * The name of the "table tab element uuid" column.
     *
     * @var string
     */
    final public const TABLE_TAB_ELEMENT_UUID = 'table_tab_element_uuid';

    #endregion

    #region • RELATIONS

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
