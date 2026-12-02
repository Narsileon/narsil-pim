<?php

declare(strict_types=1);

namespace Narsil\Pim\Implementations\Requests;

#region USE

use Illuminate\Support\Facades\Gate;
use Narsil\Base\Enums\AbilityEnum;
use Narsil\Base\Implementations\FormRequest;
use Narsil\Base\Validation\FormRule;
use Narsil\Pim\Contracts\Requests\EntityFormRequest as Contract;
use Narsil\Pim\Models\Entities\Entity;
use Narsil\Pim\Models\Entities\EntityRevision;
use Narsil\Pim\Services\Entities\EntityContentRules;

#endregion

class EntityFormRequest extends FormRequest implements Contract
{
    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function authorize(): bool
    {
        $authorized = Gate::allows(AbilityEnum::CREATE, Entity::class);

        if ($this->route('entity'))
        {
            $authorized = Gate::allows(AbilityEnum::UPDATE, $this->route('entity'));
        }

        return $authorized;
    }

    /**
     * {@inheritDoc}
     */
    public function rules(): array
    {
        $pimTable = $this->route('pimTable');
        $rules = [
            EntityRevision::TITLE => [FormRule::REQUIRED, FormRule::LIST],
            EntityRevision::TITLE . '.' . config('app.fallback_locale') => [FormRule::REQUIRED, FormRule::STRING],
            EntityRevision::TITLE . '.*' => [FormRule::NULLABLE, FormRule::STRING],
            EntityRevision::TABLE_ID => [FormRule::REQUIRED, FormRule::in([$pimTable->getKey()])],
            EntityRevision::CONTENT => [FormRule::SOMETIMES, FormRule::LIST],
            EntityRevision::PUBLISHED_FROM => [FormRule::NULLABLE, FormRule::DATE],
            EntityRevision::PUBLISHED_TO => [FormRule::NULLABLE, FormRule::DATE],
            'published' => [FormRule::SOMETIMES, FormRule::BOOLEAN],
        ];
        $contentRules = new EntityContentRules($pimTable)->rules($this->input(EntityRevision::CONTENT, []) ?? []);

        foreach ($contentRules as $key => $value)
        {
            $rules[EntityRevision::CONTENT . '.' . $key] = $value;
        }

        return $rules;
    }

    #endregion
}
