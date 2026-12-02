<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\SwitchInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Pim\Contracts\Forms\ConditionForm;
use Narsil\Pim\Contracts\Forms\TableTabElementForm as Contract;
use Narsil\Pim\Models\Collections\TableTabElement;

#endregion

class TableTabElementForm extends Form implements Contract
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        return [
            new FormStepData(
                id: 'definition',
                label: trans('narsil::ui.definition'),
                elements: [
                    new FieldData(
                        id: TableTabElement::HANDLE,
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: TableTabElement::LABEL,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: TableTabElement::DESCRIPTION,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: TableTabElement::REQUIRED,
                        width: 50,
                        input: new SwitchInputData(),
                    ),
                    new FieldData(
                        id: TableTabElement::TRANSLATABLE,
                        width: 50,
                        input: new SwitchInputData(),
                    ),
                ],
            ),
            ...app(ConditionForm::class)->steps,
        ];
    }

    #endregion
}
