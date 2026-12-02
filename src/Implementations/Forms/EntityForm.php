<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Illuminate\Database\Eloquent\Model;
use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\DatetimeInputData;
use Narsil\Base\Http\Data\Forms\Inputs\SelectInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Base\Services\ModelService;
use Narsil\Pim\Contracts\Forms\EntityForm as Contract;
use Narsil\Pim\Http\Data\Forms\FormStepData as TableStep;
use Narsil\Pim\Models\Collections\Table;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;

#endregion

class EntityForm extends Form implements Contract
{
    #region CONSTRUCTOR

    /**
     * {@inheritDoc}
     */
    public function __construct(Table $pimTable, ?Model $model = null)
    {
        $this->pimTable = $pimTable;
        parent::__construct($model);

        $this->routes([]);
    }

    #endregion

    #region PROPERTIES

    /**
     * @var Table
     */
    protected Table $pimTable;

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        $steps = [
            new FormStepData(
                id: 'definition',
                label: trans('narsil::ui.definition'),
                elements: [
                    new FieldData(
                        id: EntityRevision::TABLE_ID,
                        label: ModelService::getModelLabel(Table::TABLE),
                        readOnly: $this->model instanceof Entity,
                        required: true,
                        input: new SelectInputData(
                            defaultValue: (string) $this->pimTable->getKey(),
                            options: [
                                [
                                    'label' => $this->pimTable->{Table::SINGULAR},
                                    'value' => $this->pimTable->getKey(),
                                ],
                            ],
                        ),
                    ),
                    new FieldData(
                        id: EntityRevision::TITLE,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                ],
            ),
        ];

        foreach ($this->pimTable->{Table::RELATION_TABS} as $tab)
        {
            $step = TableStep::fromElement($tab);
            $step->id = 'content-' . $step->id;

            foreach ($step->elements as $element)
            {
                $element->id = EntityRevision::CONTENT . '.' . $element->id;

                foreach ($element->conditions ?? [] as $condition)
                {
                    $condition->handle = EntityRevision::CONTENT . '.' . $condition->handle;
                }
            }

            $steps[] = $step;
        }

        $steps[] = new FormStepData(
            id: 'sidebar',
            label: trans('narsil::ui.sidebar'),
            elements: [
                new FieldData(
                    id: EntityRevision::PUBLISHED_FROM,
                    input: new DatetimeInputData(),
                ),
                new FieldData(
                    id: EntityRevision::PUBLISHED_TO,
                    input: new DatetimeInputData(),
                ),
            ],
        );

        return $steps;
    }

    #endregion
}
