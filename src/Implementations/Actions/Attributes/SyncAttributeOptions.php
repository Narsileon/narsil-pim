<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Attributes;

#region USE

use Illuminate\Support\Arr;
use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\Attributes\SyncAttributeOptions as Contract;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeOption;

#endregion

class SyncAttributeOptions extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(Attribute $attribute, array $options): Attribute
    {
        $uuids = [];

        foreach ($options as $key => $option)
        {
            $attributeOption = AttributeOption::updateOrCreate([
                AttributeOption::ATTRIBUTE_ID => $attribute->{Attribute::ID},
                AttributeOption::VALUE => Arr::get($option, AttributeOption::VALUE),
            ], [
                AttributeOption::POSITION => $key,
                AttributeOption::LABEL => Arr::get($option, AttributeOption::LABEL),
            ]);

            $uuids[] = $attributeOption->{AttributeOption::UUID};
        }

        $attribute
            ->options()
            ->whereNotIn(AttributeOption::UUID, $uuids)
            ->delete();

        return $attribute;
    }

    #endregion
}
