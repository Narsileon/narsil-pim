<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Narsil\Base\Traits\HasTranslations;
use Narsil\Base\Traits\HasUuidPrimaryKey;
use Narsil\Base\Traits\Orderable;
use Narsil\Pim\Database\Factories\AttributeOptionFactory;

#endregion

#[UseFactory(AttributeOptionFactory::class)]
class AttributeOption extends Model
{
    use HasFactory;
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
    final public const TABLE = 'pim.attribute_options';

    #region • COLUMNS

    /**
     * The name of the "attribute id" column.
     *
     * @var string
     */
    final public const ATTRIBUTE_ID = 'attribute_id';

    /**
     * The name of the "label" column.
     *
     * @var string
     */
    final public const LABEL = 'label';

    /**
     * The name of the "value" column.
     *
     * @var string
     */
    final public const VALUE = 'value';

    #endregion

    #region • RELATIONS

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

    #endregion

    #endregion
}
