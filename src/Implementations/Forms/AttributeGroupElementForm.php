<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Forms;

#region USE

use Narsil\Base\Http\Data\Forms\FieldData;
use Narsil\Base\Http\Data\Forms\FormStepData;
use Narsil\Base\Http\Data\Forms\Inputs\SwitchInputData;
use Narsil\Base\Http\Data\Forms\Inputs\TextInputData;
use Narsil\Base\Implementations\Form;
use Narsil\Pim\Contracts\Forms\AttributeGroupElementForm as Contract;
use Narsil\Pim\Contracts\Forms\ConditionForm;
use Narsil\Pim\Models\Collections\AttributeGroupElement;

#endregion

class AttributeGroupElementForm extends Form implements Contract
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
                        id: AttributeGroupElement::HANDLE,
                        required: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroupElement::LABEL,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroupElement::DESCRIPTION,
                        required: true,
                        translatable: true,
                        input: new TextInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroupElement::REQUIRED,
                        width: 50,
                        input: new SwitchInputData(),
                    ),
                    new FieldData(
                        id: AttributeGroupElement::TRANSLATABLE,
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
