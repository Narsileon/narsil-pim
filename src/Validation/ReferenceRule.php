<?php

declare(strict_types=1);

namespace Narsil\Pim\Validation;

#region USE

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;
use Narsil\Pim\Http\Data\Forms\Inputs\EntityInputData;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;

#endregion

final class ReferenceRule implements ValidationRule
{
    #region CONSTRUCTOR

    /**
     * @param string $type
     * @param array $settings
     *
     * @return void
     */
    public function __construct(string $type, array $settings = [])
    {
        $this->type = $type;
        $this->settings = $settings;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array
     */
    private array $settings;

    /**
     * @var string
     */
    private string $type;

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $multiple = (bool) Arr::get($this->settings, EntityInputData::MULTIPLE, false);
        $valid = true;

        if ($multiple && (!is_array($value) || !Arr::isList($value)))
        {
            $valid = false;
        }

        if (!$multiple && !is_string($value))
        {
            $valid = false;
        }
        $model = Table::class;

        if ($this->type === EntityInputData::TYPE)
        {
            $model = Entity::class;
        }
        $table = (new $model())->getTable();
        $allowed = Arr::get($this->settings, EntityInputData::COLLECTIONS, []);

        foreach (Arr::wrap($value) as $identifier)
        {
            if (!is_string($identifier) || !preg_match('/^' . preg_quote($table, '/') . '-([1-9][0-9]*)$/D', $identifier, $matches))
            {
                $valid = false;
            }
            else
            {
                $query = $model::query()->withoutEagerLoads()->whereKey($matches[1]);

                if ($allowed !== [])
                {
                    $column = Table::ID;

                    if ($this->type === EntityInputData::TYPE)
                    {
                        $column = Entity::TABLE_ID;
                    }
                    $query->whereIn($column, $allowed);
                }

                if (!$query->exists())
                {
                    $valid = false;
                }
            }
        }

        if (!$valid)
        {
            $fail(trans('narsil-pim::errors.descriptions.invalid_reference'));
        }
    }

    #endregion
}
