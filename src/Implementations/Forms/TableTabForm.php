<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Pim\Contracts\Forms\TableTabForm as Contract;
use Narsil\Pim\Models\Collections\TableTab;

#endregion

class TableTabForm extends Form implements Contract
{
    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getSteps(): array
    {
        return [
            new FormStepData(
                elements: [
                    new FieldData(
                        id: TableTab::HANDLE,
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: TableTab::LABEL,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                ],
            ),
        ];
    }

    #endregion
}
