<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Collections;

#region USE

use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Casts\Attribute as EloquentAttribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Narsil\Base\Models\Forms\AbstractInput;
use Narsil\Base\Models\ValidationRule;
use Narsil\Base\Services\InputService;
use Narsil\Base\Traits\HasValidationRules;
use Narsil\Pim\Database\Factories\AttributeFactory;
use Narsil\Pim\Policies\AttributePolicy;

#endregion

#[UseFactory(AttributeFactory::class)]
#[UsePolicy(AttributePolicy::class)]
class Attribute extends AbstractInput
{
    use HasFactory;
    use HasValidationRules;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->with = [
            self::RELATION_OPTIONS,
            self::RELATION_VALIDATION_RULES,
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
    final public const TABLE = 'pim.attributes';

    #region • RELATIONS

    /**
     * The name of the "attribute group elements" relation.
     *
     * @var string
     */
    final public const RELATION_ATTRIBUTE_GROUP_ELEMENTS = 'attribute_group_elements';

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
     * @return HasMany
     */
    final public function options(): HasMany
    {
        return $this
            ->hasMany(
                AttributeOption::class,
                AttributeOption::ATTRIBUTE_ID,
                self::ID,
            )
            ->orderby(AttributeOption::POSITION);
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

    /**
     * @return BelongsToMany
     */
    final public function validation_rules(): BelongsToMany
    {
        return $this
            ->belongsToMany(
                ValidationRule::class,
                AttributeValidationRule::class,
                AttributeValidationRule::ATTRIBUTE_ID,
                AttributeValidationRule::VALIDATION_RULE_ID,
            )
            ->using(AttributeValidationRule::class);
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
                if ($type = $this->{self::TYPE})
                {
                    return InputService::getIcon($type);
                }

                return null;
            },
        );
    }

    #endregion

    #endregion
}
