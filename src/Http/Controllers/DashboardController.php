<?php

declare(strict_types=1);

namespace Narsil\Pim\Http\Controllers;

#region USE

use Illuminate\View\View;
use Narsil\Base\Http\Controllers\RenderController;
use Narsil\Pim\Contracts\Requests\DashboardRequest;

#endregion

final class DashboardController extends RenderController
{
    #region PUBLIC METHODS

    /**
     * @param DashboardRequest $request
     *
     * @return View
     */
    public function __invoke(DashboardRequest $request): View
    {
        return $this->renderBlade('narsil-pim::index');
    }

    #endregion

    #region PROTECTED METHODS

    /**
     * {@inheritDoc}
     */
    protected function getDescription(): string
    {
        return trans('narsil::ui.dashboard');
    }

    /**
     * {@inheritDoc}
     */
    protected function getTitle(): string
    {
        return trans('narsil::ui.dashboard');
    }

    #endregion
}
