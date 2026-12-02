<?php

declare(strict_types=1);

#region USE

use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Collections\TableTab;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

return [
    Attribute::TABLE => 'Attribut|Attribute',
    AttributeGroup::TABLE => 'Attributgruppe|Attributgruppen',
    Entity::TABLE => 'Eintrag|Einträge',
    EntityRevision::TABLE => 'Revision|Revisionen',
    Table::TABLE => 'Tabelle|Tabellen',
    TableTab::TABLE => 'Reiter|Reiter',
];
