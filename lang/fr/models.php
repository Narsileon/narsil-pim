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
    Attribute::TABLE => 'attribut|attributs',
    AttributeGroup::TABLE => 'groupe d’attributs|groupes d’attributs',
    Entity::TABLE => 'entité|entités',
    EntityRevision::TABLE => 'révision|révisions',
    Table::TABLE => 'table|tables',
    TableTab::TABLE => 'onglet|onglets',
];
