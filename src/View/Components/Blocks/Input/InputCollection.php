<?php

declare(strict_types=1);

namespace Narsil\Pim\View\Components\Blocks\Input;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Narsil\Pim\Models\Collections\Table;

#endregion

final class InputCollection extends Component
{
    #region CONSTRUCTOR

    /**
     * @param mixed $element
     * @param mixed $id
     * @param mixed $input
     * @param mixed $languages
     * @param string|null $name
     * @param mixed $value
     *
     * @return void
     */
    public function __construct(mixed $element, mixed $id, mixed $input, mixed $languages = [], ?string $name = null, mixed $value = null)
    {
        $this->id = (string) $id;
        $this->name = $name ?? (string) $id;
        $this->multiple = (bool) ($input->multiple ?? false);
        $this->required = (bool) ($element->required ?? false);
        $this->value = $value;
        $this->options = $this->getOptions($input);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string
     */
    public readonly string $id;

    /**
     * @var bool
     */
    public readonly bool $multiple;

    /**
     * @var string
     */
    public readonly string $name;

    /**
     * @var array
     */
    public readonly array $options;

    /**
     * @var bool
     */
    public readonly bool $required;

    /**
     * @var mixed
     */
    public readonly mixed $value;

    #endregion
    
    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('narsil-pim::components.blocks.input.input-collection');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param mixed $input
     *
     * @return array
     */
    private function getOptions(mixed $input): array
    {
        $query = Table::query()->withoutEagerLoads()->orderBy(Table::ID);

        if (($input->collections ?? []) !== [])
        {
            $query->whereKey($input->collections);
        }

        return $query->get()->map(function (Table $pimTable)
        {
            return $pimTable->toOption();
        })->all();
    }

    #endregion
}
