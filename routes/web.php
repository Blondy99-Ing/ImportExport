<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\ExpeditionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [AppController::class, 'index'])->name('app.index');

Route::get('/track', [AppController::class, 'tracking'])->name('app.tracking');






Route::prefix('admin')->group(function () {
    Route::get('/expeditions', [ExpeditionController::class, 'index'])->name('expeditions.index');
    Route::get('/expeditions/create', [ExpeditionController::class, 'create'])->name('expeditions.create');
    Route::post('/expeditions', [ExpeditionController::class, 'store'])->name('expeditions.store');
    Route::get('/expeditions/{id}/edit', [ExpeditionController::class, 'edit'])->name('expeditions.edit');
    Route::put('/expeditions/{id}', [ExpeditionController::class, 'update'])->name('expeditions.update');
    Route::delete('/expeditions/{id}', [ExpeditionController::class, 'destroy'])->name('expeditions.destroy');
    Route::post('/find-user', [ExpeditionController::class, 'findUser'])->name('expeditions.findUser');
});
