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
    Attribute::TABLE => 'attribute|attributes',
    AttributeGroup::TABLE => 'attribute group|attribute groups',
    Entity::TABLE => 'entity|entities',
    EntityRevision::TABLE => 'revision|revisions',
    Table::TABLE => 'table|tables',
    TableTab::TABLE => 'tab|tabs',
];
