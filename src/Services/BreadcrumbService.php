<?php

declare(strict_types=1);

namespace Narsil\Pim\Services;

#region USE

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Narsil\Base\Services\ModelDefinitionService;
use Narsil\Base\Services\ModelService;

#endregion

abstract class BreadcrumbService
{
    #region PUBLIC METHODS

    /**
     * @param Request $request
     *
     * @return array
     */
    public static function getBreadcrumbs(Request $request): array
    {
        $segments = $request->segments();

        $breadcrumbs = [];

        $path = '';

        foreach ($segments as $segment)
        {
            $path .= '/' . $segment;

            if (in_array($segment, ['narsil', 'pim'], true))
            {
                continue;
            }

            if (ctype_digit($segment))
            {
                $breadcrumbs[] = [
                    'label' => $segment,
                    'href' => null,
                ];
            }
            else
            {

                $key = Str::replace('-', '_', (string) $segment);

                $definition = app(ModelDefinitionService::class)->findRoute($segment);
                $table = $key;

                if ($definition)
                {
                    $model = $definition->model();
                    $table = (new $model())->getTable();
                }

                $label = ModelService::getTableLabel($table);

                if (Str::contains($label, '::'))
                {
                    $label = trans('narsil-pim::ui.' . $key);
                }

                if (Str::contains($label, '::'))
                {
                    $label = trans('narsil::ui.' . $key);
                }

                if (Str::contains($label, '::'))
                {
                    $label = $key;
                }

                $breadcrumbs[] = [
                    'label' => $label,
                    'href' => $path,
                ];
            }
        }

        return $breadcrumbs;
    }

    #endregion
}
