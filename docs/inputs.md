# Inputs

PIM registers `EntityInputData` (`entity`) and `CollectionInputData` (`collection`) through base's field registry. Their settings discover available collections from PIM tables. `collections` contains allowed table IDs; an empty list allows all collections. `multiple` defaults to false.

## References

Entity values use stable identifiers such as `pim.entities-12`. Collection values use identifiers such as `pim.tables-3`. Single fields store one identifier; multiple fields store an ordered array. Settings and submitted references are validated server-side, including collection membership.

CMS resolves entity fields to published entity data through base's `RelationInput` contract. Collection fields resolve to collection metadata containing `id`, `identifier`, `handle`, and `label`. Renderers use `ContentResolver::collection($references)` to query currently published members, with their own sorting and pagination. `ContentResolver::entities($references)` returns published entities in selection order.

`ContentResolver::content($revision)` returns table-shaped field values, retaining translation maps for translatable fields. Consumers select the requested language and fallback. Reference resolution does not recursively expand embedded entity references.
