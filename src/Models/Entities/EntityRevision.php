<?php

declare(strict_types=1);

namespace Narsil\Pim\Models\Entities;

#region USE

use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Narsil\Base\Models\Revisions\AbstractRevision;
use Narsil\Base\Traits\HasTranslations;
use Narsil\Pim\Contracts\Actions\Entities\ReplicateEntityRevision;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Observers\EntityRevisionObserver;

#endregion

#[ObservedBy(EntityRevisionObserver::class)]
final class EntityRevision extends AbstractRevision
{
    use HasTranslations;

    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(array $attributes = [])
    {
        $this->table = self::TABLE;

        $this->guarded = [];

        $this->translatable = [
            self::TITLE,
        ];

        $this->with = [
            self::RELATION_TABLE,
        ];

        $this->mergeCasts([
            self::PUBLISHED_FROM => 'datetime',
            self::PUBLISHED_TO => 'datetime',
        ]);

        parent::__construct($attributes);
    }

    #endregion

    #region CONSTANTS

    /**
     * @var string[]
     */
    public const SETTINGS = [
        self::TITLE,
    ];

    /**
     * @var string
     */
    public const TABLE = 'pim.entity_revisions';

    #region • COLUMNS

    /**
     * @var string
     */
    public const ENTITY_ID = 'entity_id';

    /**
     * @var string
     */
    public const PUBLISHED_FROM = 'published_from';

    /**
     * @var string
     */
    public const PUBLISHED_TO = 'published_to';

    /**
     * @var string
     */
    public const TABLE_ID = 'table_id';

    /**
     * @var string
     */
    public const TITLE = 'title';

    #endregion

    #region • ATTRIBUTES

    /**
     * @var string
     */
    public const CONTENT = 'content';

    #endregion

    #region • RELATIONS

    /**
     * @var string
     */
    public const RELATION_ENTITY = 'entity';

    /**
     * @var string
     */
    public const RELATION_NODES = 'nodes';

    /**
     * @var string
     */
    public const RELATION_TABLE = 'table';

    #endregion

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function snapshot(): static
    {
        return app(ReplicateEntityRevision::class)->run($this);
    }

    #region • RELATIONSHIPS

    /**
     * @return BelongsTo
     */
    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class, self::ENTITY_ID, Entity::ID);
    }

    /**
     * @return HasMany
     */
    public function nodes(): HasMany
    {
        return $this->hasMany(EntityNode::class, EntityNode::OWNER_UUID, self::UUID)->orderBy(EntityNode::POSITION);
    }

    /**
     * @return BelongsTo
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class, self::TABLE_ID, Table::ID);
    }

    #endregion

    #endregion
}
