<?php

declare(strict_types=1);
#region USE

use Illuminate\Support\Facades\Route;
use Narsil\Base\Services\ModelRouteRegistrar;
use Narsil\Pim\Http\Controllers\Collections\CollectionIndexController;
use Narsil\Pim\Http\Controllers\DashboardController;
use Narsil\Pim\Http\Controllers\Entities\EntityController;
use Narsil\Pim\Http\Controllers\Entities\EntitySearchController;

#endregion
Route::middleware(['auth', 'verified'])->group(function (): void
{
    Route::get('/', DashboardController::class)->name('pim.home');

    app(ModelRouteRegistrar::class)->register('Narsil\\Pim\\');
    Route::get('/entities/search', EntitySearchController::class)->name('entities.search');
    Route::get('/collections', CollectionIndexController::class)->name('pim-collections.index');
    Route::get('/collections/{pimTable:handle}', [EntityController::class, 'index'])->name('entities.index');
    Route::get('/collections/{pimTable:handle}/create', [EntityController::class, 'create'])->name('entities.create');
    Route::post('/collections/{pimTable:handle}', [EntityController::class, 'store'])->name('entities.store');
    Route::get('/collections/{pimTable:handle}/{entity}/edit', [EntityController::class, 'edit'])->name('entities.edit');
    Route::patch('/collections/{pimTable:handle}/{entity}', [EntityController::class, 'update'])->name('entities.update');
    Route::delete('/collections/{pimTable:handle}/{entity}', [EntityController::class, 'destroy'])->name('entities.destroy');
    Route::post('/collections/{pimTable:handle}/{entity}/publish', [EntityController::class, 'publish'])->name('entities.publish');
    Route::post('/collections/{pimTable:handle}/{entity}/unpublish', [EntityController::class, 'unpublish'])->name('entities.unpublish');
    Route::post('/collections/{pimTable:handle}/{entity}/restore', [EntityController::class, 'restore'])->name('entities.restore');
    Route::post('/collections/{pimTable:handle}/{entity}/replicate', [EntityController::class, 'replicate'])->name('entities.replicate');
});
