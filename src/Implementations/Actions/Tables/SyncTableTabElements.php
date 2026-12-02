<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Actions\Tables;

#region USE

use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Narsil\Base\Implementations\Action;
use Narsil\Pim\Contracts\Actions\Elements\SyncElementConditions;
use Narsil\Pim\Contracts\Actions\Tables\SyncTableTabElements as Contract;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Collections\TableTabElement;

#endregion

class SyncTableTabElements extends Action implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function run(TableTab $tableTab, array $elements): TableTab
    {
        $uuids = [];

        foreach ($elements as $position => $element)
        {
            $identifier = Arr::get($element, TableTabElement::ATTRIBUTE_IDENTIFIER);

            if (!$identifier || !Str::contains($identifier, '-'))
            {
                continue;
            }

            [$table, $id] = explode('-', $identifier);

            $tableTabElement = TableTabElement::updateOrCreate([
                TableTabElement::OWNER_UUID => $tableTab->{TableTab::UUID},
                TableTabElement::HANDLE => Arr::get($element, TableTabElement::HANDLE),
                TableTabElement::BASE_TYPE => $table,
                TableTabElement::BASE_ID => $id,
            ], [
                TableTabElement::DESCRIPTION => Arr::get($element, TableTabElement::DESCRIPTION),
                TableTabElement::LABEL => Arr::get($element, TableTabElement::LABEL),
                TableTabElement::POSITION => $position,
                TableTabElement::REQUIRED => Arr::get($element, TableTabElement::REQUIRED, false),
                TableTabElement::TRANSLATABLE => Arr::get($element, TableTabElement::TRANSLATABLE, false),
                TableTabElement::WIDTH => Arr::get($element, TableTabElement::WIDTH, 100),
            ]);

            app(SyncElementConditions::class)
                ->run($tableTabElement, Arr::get($element, TableTabElement::RELATION_CONDITIONS, []));

            $uuids[] = $tableTabElement->{TableTabElement::UUID};
        }

        $tableTab
            ->elements()
            ->whereNotIn(TableTabElement::UUID, $uuids)
            ->delete();

        return $tableTab;
    }

    #endregion
}
