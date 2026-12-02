<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\AttributeGroups;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\AttributeGroups\SyncAttributeGroupElements as Contract;
use Narsil\Pim\Contracts\Actions\Elements\SyncElementConditions;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

class SyncAttributeGroupElements extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(AttributeGroup $attributeGroup, array $elements): AttributeGroup
    {
        $uuids = [];

        foreach ($elements as $position => $element)
        {
            $identifier = Arr::get($element, AttributeGroupElement::ATTRIBUTE_IDENTIFIER);

            if (!$identifier || !Str::contains($identifier, '-'))
            {
                continue;
            }

            [$table, $id] = explode('-', $identifier);

            $attributeGroupElement = AttributeGroupElement::updateOrCreate([
                AttributeGroupElement::OWNER_ID => $attributeGroup->{AttributeGroup::ID},
                AttributeGroupElement::HANDLE => Arr::get($element, AttributeGroupElement::HANDLE),
                AttributeGroupElement::BASE_TYPE => $table,
                AttributeGroupElement::BASE_ID => $id,
            ], [
                AttributeGroupElement::DESCRIPTION => Arr::get($element, AttributeGroupElement::DESCRIPTION),
                AttributeGroupElement::LABEL => Arr::get($element, AttributeGroupElement::LABEL),
                AttributeGroupElement::POSITION => $position,
                AttributeGroupElement::REQUIRED => Arr::get($element, AttributeGroupElement::REQUIRED, false),
                AttributeGroupElement::TRANSLATABLE => Arr::get($element, AttributeGroupElement::TRANSLATABLE, false),
                AttributeGroupElement::WIDTH => Arr::get($element, AttributeGroupElement::WIDTH, 100),
            ]);

            app(SyncElementConditions::class)
                ->run($attributeGroupElement, Arr::get($element, AttributeGroupElement::RELATION_CONDITIONS, []));

            $uuids[] = $attributeGroupElement->{AttributeGroupElement::UUID};
        }

        $attributeGroup
            ->elements()
            ->whereNotIn(AttributeGroupElement::UUID, $uuids)
            ->delete();

        return $attributeGroup;
    }

    #endregion
}
