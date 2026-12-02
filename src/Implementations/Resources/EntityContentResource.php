<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Resources;

#region USE

use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Narsil\Base\Implementations\Resource;
use Narsil\Base\Models\Forms\AbstractFormElement;
use Narsil\Pim\Contracts\Resources\EntityContentResource as Contract;
use Narsil\Pim\Models\Collections\Attribute;
use Narsil\Pim\Models\Collections\AttributeGroup;
use Narsil\Pim\Models\Entities\EntityNode;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

class EntityContentResource extends Resource implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(mixed $resource)
    {
        $resource->loadMissing([
            EntityRevision::RELATION_NODES . '.' . EntityNode::RELATION_ELEMENT . '.' . AbstractFormElement::RELATION_BASE,
        ]);
        $this->nodes = $resource->{EntityRevision::RELATION_NODES}
            ->groupBy(EntityNode::PARENT_UUID);

        parent::__construct($resource);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array
     */
    protected array $data = [];

    /**
     * @var Collection<string,EntityNode>
     */
    protected readonly Collection $nodes;

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function toArray(Request $request): array
    {
        $this->data = [];

        $this->processNodes();

        return $this->data;
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * @param string|null $parentUuid
     * @param string|null $path
     *
     * @return void
     */
    protected function processNodes(?string $parentUuid = null, ?string $path = null): void
    {
        $nodes = $this->nodes->get($parentUuid, []);

        foreach ($nodes as $node)
        {
            $element = $node->{EntityNode::RELATION_ELEMENT};

            $handle = $element->{AbstractFormElement::HANDLE};

            if ($element->{AbstractFormElement::BASE_TYPE} === Attribute::TABLE)
            {
                $key = $handle;

                if ($path)
                {
                    $key = "$path.$handle";
                }

                if ($element->{AbstractFormElement::TRANSLATABLE})
                {
                    $value = $node->getTranslations(EntityNode::VALUE);

                    if (empty($value))
                    {
                        $value = [];
                    }
                }
                else
                {
                    $value = null;

                    if ($node->getTranslations(EntityNode::VALUE) !== [])
                    {
                        $value = $node->{EntityNode::VALUE};
                    }
                }

                if ($element->{AbstractFormElement::TRANSLATABLE})
                {
                    foreach ($value as $language => $translation)
                    {
                        if (is_array($translation) && isset($translation['asset']))
                        {
                            $value[$language] = $translation['asset'];
                        }
                    }
                }
                elseif (is_array($value) && isset($value['asset']))
                {
                    $value = $value['asset'];
                }

                Arr::set($this->data, $key, $value);
            }
            else
            {
                $attributeGroup = $element->{AbstractFormElement::RELATION_BASE};

                if ($attributeGroup->{AttributeGroup::VIRTUAL})
                {
                    $nextPath = $path;
                }
                else
                {
                    $nextPath = $handle;

                    if ($path)
                    {
                        $nextPath = "$path.$handle";
                    }
                }

                $this->processNodes($node->{EntityNode::UUID}, $nextPath);
            }
        }
    }

    #endregion
}
