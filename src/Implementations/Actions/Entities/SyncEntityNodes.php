<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Entities;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Narsil\Base\Implementations\Action;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Contracts\Actions\Entities\SyncEntityNodes as Contract;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

class SyncEntityNodes extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(EntityRevision $revision, array $attributes): EntityRevision
    {
        foreach ($revision->{EntityRevision::RELATION_TABLE}->{Table::RELATION_TABS} as $tableTab)
        {
            static::syncElements($revision, $tableTab->{TableTab::RELATION_ELEMENTS}, $attributes);
        }

        return $revision;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param EntityRevision $revision
     * @param Collection $elements
     * @param array $attributes
     * @param EntityNode|null $parent
     * @param string|null $path
     *
     * @return void
     */
    private static function syncElements(
        EntityRevision $revision,
        Collection $elements,
        array $attributes,
        ?EntityNode $parent = null,
        ?string $path = null,
    ): void {

        foreach ($elements as $position => $element)
        {
            $handle = $element->{AbstractFormElement::HANDLE};

            if ($element->{AbstractFormElement::BASE_TYPE} === Attribute::TABLE)
            {
                $key = $handle;

                if ($path)
                {
                    $key = "$path.$handle";
                }

                $value = Arr::get($attributes, $key, []);

                EntityNode::create([
                    EntityNode::ELEMENT_ID => $element->getKey(),
                    EntityNode::ELEMENT_TYPE => $element->getTable(),
                    EntityNode::OWNER_UUID => $revision->{EntityRevision::UUID},
                    EntityNode::PARENT_UUID => $parent?->getKey(),
                    EntityNode::PATH => $key,
                    EntityNode::POSITION => $position,
                    EntityNode::VALUE => $value,
                ]);
            }
            else
            {
                $attributeGroup = $element->{AbstractFormElement::RELATION_BASE};

                if ($attributeGroup->{AttributeGroup::VIRTUAL})
                {
                    $nextPath = $path;
                }
                else
                {
                    $nextPath = $handle;

                    if ($path)
                    {
                        $nextPath = "$path.$handle";
                    }
                }

                $attributeGroupNode = EntityNode::create([
                    EntityNode::ELEMENT_ID => $element->getKey(),
                    EntityNode::ELEMENT_TYPE => $element->getTable(),
                    EntityNode::OWNER_UUID => $revision->{EntityRevision::UUID},
                    EntityNode::PARENT_UUID => $parent?->getKey(),
                    EntityNode::PATH => $nextPath,
                    EntityNode::POSITION => $position,
                ]);

                static::syncElements($revision, $attributeGroup->{AttributeGroup::RELATION_ELEMENTS}, $attributes, $attributeGroupNode, $nextPath);
            }
        }
    }

    #endregion
}
