<?php

declare(strict_types=1);

namespace Narsil\Pim\Observers;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\InputData;
use Narsil\Base\Http\Data\Forms\Inputs\TableInputData;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Base\Narsil;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroupElement;
use Narsil\Pim\Models\Collections\TableTabElement;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityNodeRelation;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

class EntityNodeObserver
{
    #region PUBLIC METHODS

    /**
     * @param EntityNode $model
     *
     * @return void
     */
    public function saved(EntityNode $model): void
    {
        if ($model->{EntityNode::ELEMENT_TYPE})
        {
            $this->syncRelations($model);
        }
    }

    /**
     * @param EntityNode $model
     *
     * @return void
     */
    public function saving(EntityNode $model): void
    {
        if ($model->owner()->value(EntityRevision::REVISION) !== -1)
        {
            throw ValidationException::withMessages(['content' => 'Saved entity revisions cannot be edited.']);
        }

        match ($model->{EntityNode::ELEMENT_TYPE})
        {
            AttributeGroupElement::TABLE => $model->{EntityNode::ATTRIBUTE_GROUP_ELEMENT_UUID} = $model->{EntityNode::ELEMENT_ID},
            TableTabElement::TABLE => $model->{EntityNode::TABLE_TAB_ELEMENT_UUID} = $model->{EntityNode::ELEMENT_ID},
            default => null,
        };
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @param EntityNode $entityNode
     *
     * @return void
     */
    protected function syncRelations(EntityNode $entityNode): void
    {
        $entityNode->loadMissing([
            EntityNode::RELATION_ELEMENT . '.' . AbstractFormElement::RELATION_BASE,
        ]);

        $attribute = $entityNode->{EntityNode::RELATION_ELEMENT}?->{AbstractFormElement::RELATION_BASE};

        if (in_array($attribute?->{Attribute::TYPE}, app(Narsil::class)
            ->relations()) || $attribute?->{Attribute::TYPE} === TableInputData::TYPE)
        {
            $entityNode->relations()->delete();

            foreach ($entityNode->getTranslations(EntityNode::VALUE) as $language => $translation)
            {
                $identifiers = $this->getIdentifiers($attribute, $translation);

                foreach ($identifiers as $identifier)
                {
                    if (is_string($identifier) && Str::contains($identifier, '-'))
                    {
                        [$table, $id] = explode('-', $identifier, 2);

                        $entityNode->relations()->create([
                            EntityNodeRelation::LANGUAGE => $language,
                            EntityNodeRelation::OWNER_UUID => $entityNode->{EntityNode::OWNER_UUID},
                            EntityNodeRelation::TARGET_ID => $id,
                            EntityNodeRelation::TARGET_TYPE => $table,
                        ]);
                    }
                }
            }
        }
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param Attribute $attribute
     * @param mixed $translation
     *
     * @return array
     */
    private function getIdentifiers(Attribute $attribute, mixed $translation): array
    {
        if (is_array($translation) && isset($translation['asset']))
        {
            $translation = $translation['asset'];
        }

        $identifiers = Arr::wrap($translation);

        if ($attribute->{Attribute::TYPE} === TableInputData::TYPE)
        {
            $identifiers = [];

            foreach (Arr::get((array) $attribute->{Attribute::SETTINGS}, TableInputData::COLUMNS, []) as $column)
            {
                if (in_array(Arr::get($column, FieldData::INPUT . '.' . InputData::TYPE), app(Narsil::class)
                    ->relations(), true))
                {
                    $columnId = Arr::get($column, FieldData::ID);
                    $columnValues = Arr::pluck($translation, $columnId);
                    $columnIdentifiers = Arr::flatten($columnValues);

                    $identifiers = collect($identifiers)
                        ->merge($columnIdentifiers)
                        ->all();
                }
            }
        }

        return $identifiers;
    }

    #endregion
}
