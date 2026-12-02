# Entities

Each table definition creates one collection with a handle and localized singular/plural labels. Tables have tabs containing attributes and attribute groups, using conditions, widths, ordering, validation, and nested fieldsets.

## Storage

The `pim` schema holds shared `entities`, `entity_revisions`, `entity_nodes`, and `entity_node_relation` tables. No collection creates its own physical table or SQL view. Table membership, revision numbers, publication dates, and published references are indexed.

`Entity` is the stable identity. It owns draft and published revision pointers. `EntityRevision` stores immutable saved content; revision `-1` is the editable draft. Nodes and relations belong to a revision. Entities are shared across sites and localize their title and translatable content fields.

## Lifecycle

Use `Narsil\Pim\Services\Entities\EntityService` for creation, saving, duplication, publication, unpublication, and restoration. Saving creates a numbered revision without replacing the published pointer. Restoration creates a draft from a saved revision. Duplication produces an independent, unpublished entity.

Scheduled revisions use `published_from` and optional `published_to`. Public queries always exclude unpublished and expired content, including between scheduler runs. The service retains the latest ten revisions and protects published and scheduled revisions from pruning.

The admin uses the base TanStack resource table with collection-specific presets, filters, sorting, and pagination. Policy checks protect every entity action, and table routes reject entities from other collections.
