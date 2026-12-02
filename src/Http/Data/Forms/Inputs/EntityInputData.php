<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Data\Forms\Inputs;

#region USE

use Narsil\Base\Contracts\RelationInput;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\InputData;
use Narsil\Base\Http\Data\Forms\Inputs\SelectInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SwitchInputData;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\ContentResolver;
use Narsil\Pim\Validation\ReferenceRule;

#endregion

final class EntityInputData extends InputData implements RelationInput
{
    #region CONSTRUCTOR

    /**
     * @param mixed $defaultValue
     * @param array $collections
     * @param bool $multiple
     *
     * @return void
     */
    public function __construct(mixed $defaultValue = null, array $collections = [], bool $multiple = false)
    {
        $this->set(self::DEFAULT_VALUE, $defaultValue);
        $this->set(self::COLLECTIONS, $collections);
        $this->set(self::MULTIPLE, $multiple);

        parent::__construct(self::TYPE);
    }

    #endregion

    #region CONSTANTS

    /**
     * @var string
     */
    final public const TYPE = 'entity';

    /**
     * @var string
     */
    final public const COLLECTIONS = 'collections';

    /**
     * @var string
     */
    final public const MULTIPLE = 'multiple';

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public static function getInputForm(?string $prefix = null): array
    {
        $options = Table::query()->withoutEagerLoads()->orderBy(Table::ID)->get()->map(function (Table $pimTable): array
        {
            return ['label' => $pimTable->{Table::PLURAL}, 'value' => $pimTable->getKey()];
        })->all();

        return [
            new FieldData(
                id: self::COLLECTIONS,
                label: trans('narsil-pim::ui.collection'),
                prefix: $prefix,
                input: new SelectInputData(multiple: true, options: $options),
            ),
            new FieldData(
                id: self::MULTIPLE,
                label: trans('narsil-pim::ui.allow_multiple_selections'),
                prefix: $prefix,
                input: new SwitchInputData(),
            ),
        ];
    }

    /**
     * {@inheritDoc}
     */
    public static function resolveReference(string $identifier): mixed
    {
        $entity = app(ContentResolver::class)->entities($identifier)->first();
        $value = null;

        if ($entity)
        {
            $revision = $entity->{Entity::RELATION_PUBLISHED_REVISION};
            $value = [
                'id' => $entity->getKey(),
                'identifier' => $identifier,
                'title' => $revision->{EntityRevision::TITLE},
                'content' => app(ContentResolver::class)->content($revision),
            ];
        }

        return $value;
    }

    /**
     * {@inheritDoc}
     */
    public static function settingsRules(): array
    {
        return [
            self::COLLECTIONS => [FormRule::SOMETIMES, FormRule::LIST],
            self::COLLECTIONS . '.*' => [FormRule::INTEGER, FormRule::exists(Table::class, Table::ID)],
            self::MULTIPLE => [FormRule::SOMETIMES, FormRule::BOOLEAN],
        ];
    }

    /**
     * {@inheritDoc}
     */
    public static function validationRules(array $settings = []): array
    {
        return [new ReferenceRule(self::TYPE, $settings)];
    }

    #endregion
}
