<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Traits\HasUuidPrimaryKey;

#endregion

class AttributeValidationRule extends Pivot
{
    use HasUuidPrimaryKey;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->timestamps = false;

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'pim.attribute_validation_rule';

    #region • COLUMNS

    /**
     * The name of the "attribute id" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_ID = 'attribute_id';

    /**
     * The name of the "rule id" column.
     *
     * @var string
     */
    final public const VALIDATION_RULE_ID = 'validation_rule_id';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "attribute" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE = 'attribute';

    /**
     * The name of the "validation rule" relation.
     *
     * @var string
     */
    final public const RELATION_VALIDATION_RULE = 'validation_rule';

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
    final public function validation_rule(): BelongsTo
    {
        return $this
            ->belongsTo(
                ValidationRule::class,
                self::VALIDATION_RULE_ID,
                ValidationRule::ID,
            );
    }

    #endregion

    #endregion
}
