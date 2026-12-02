<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Entities;

#region USE

use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Narsil\Base\Http\Data\OptionData;
use Narsil\Base\Interfaces\Searchable;
use Narsil\Base\Traits\HasIdentifier;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Policies\EntityPolicy;

#endregion

#[UsePolicy(EntityPolicy::class)]
final class Entity extends Model implements Searchable
{
    use HasIdentifier;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;
        $this->guarded = [self::ID];
        $this->with = [self::RELATION_DRAFT, self::RELATION_PUBLISHED_REVISION];
        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * The table associated with the model.
     *
     * @var string
     */
    final public const TABLE = 'pim.entities';

    #region • COLUMNS

    /**
     * The name of the "draft_revision_uuid" column.
     *
     * @var string
     */
    final public const DRAFT_REVISION_UUID = 'draft_revision_uuid';

    /**
     * The name of the "id" column.
     *
     * @var string
     */
    final public const ID = 'id';

    /**
     * The name of the "published_revision_uuid" column.
     *
     * @var string
     */
    final public const PUBLISHED_REVISION_UUID = 'published_revision_uuid';

    /**
     * The name of the "table_id" column.
     *
     * @var string
     */
    final public const TABLE_ID = 'table_id';

    #endregion

    #region • RELATIONS

    /**
     * The name of the "draft" relation.
     *
     * @var string
     */
    final public const RELATION_DRAFT = 'draft';

    /**
     * The name of the "published_revision" relation.
     *
     * @var string
     */
    final public const RELATION_PUBLISHED_REVISION = 'published_revision';

    /**
     * The name of the "revisions" relation.
     *
     * @var string
     */
    final public const RELATION_REVISIONS = 'revisions';

    /**
     * The name of the "table" relation.
     *
     * @var string
     */
    final public const RELATION_TABLE = 'table';

    #endregion

    #endregion

    #region PUBLIC METHODS

    /**
     * @return BelongsTo
     */
    public function draft(): BelongsTo
    {
        return $this->belongsTo(EntityRevision::class, self::DRAFT_REVISION_UUID, EntityRevision::UUID);
    }

    /**
     * @return BelongsTo
     */
    public function published_revision(): BelongsTo
    {
        return $this->belongsTo(EntityRevision::class, self::PUBLISHED_REVISION_UUID, EntityRevision::UUID);
    }

    /**
     * @param bool $preview
     *
     * @return EntityRevision|null
     */
    public function revision(bool $preview = true): ?EntityRevision
    {
        $revision = $this->{self::RELATION_PUBLISHED_REVISION};

        if ($preview)
        {
            $revision = $this->{self::RELATION_DRAFT} ?? $this->revisions()
                ->where(EntityRevision::REVISION, '>', 0)
                ->first();
        }

        return $revision;
    }

    /**
     * @return HasMany
     */
    public function revisions(): HasMany
    {
        return $this->hasMany(EntityRevision::class, EntityRevision::ENTITY_ID, self::ID)
            ->orderByDesc(EntityRevision::REVISION);
    }

    /**
     * @return BelongsTo
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class, self::TABLE_ID, Table::ID);
    }

    /**
     * {@inheritDoc}
     */
    public function toOption(): OptionData
    {
        return new OptionData(
            label: $this->revision()?->{EntityRevision::TITLE} ?? (string) $this->getKey(),
            value: $this->{self::ATTRIBUTE_IDENTIFIER},
        )->identifier($this->{self::ATTRIBUTE_IDENTIFIER});
    }

    #endregion
}
