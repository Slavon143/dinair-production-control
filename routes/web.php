<?php

use App\Http\Controllers\PleatProductionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/pleat', [PleatProductionController::class, 'index'])
        ->name('pleat.index');

    Route::post('/pleat', [PleatProductionController::class, 'store'])
        ->name('pleat.store');

    Route::delete('/pleat/{pleatProduction}', [PleatProductionController::class, 'destroy'])
        ->name('pleat.destroy');

    Route::get('/settings', [SettingsController::class, 'index'])
        ->name('settings.index');

    Route::post('/settings/materials', [SettingsController::class, 'storeMaterial'])
        ->name('settings.materials.store');

    Route::delete('/settings/materials/{material}', [SettingsController::class, 'deleteMaterial'])
        ->name('settings.materials.delete');

    Route::post('/settings/roll-widths', [SettingsController::class, 'storeRollWidth'])
        ->name('settings.roll-widths.store');

    Route::delete('/settings/roll-widths/{rollWidth}', [SettingsController::class, 'deleteRollWidth'])
        ->name('settings.roll-widths.delete');

    Route::post('/settings/pleat-settings', [SettingsController::class, 'storePleatSetting'])
        ->name('settings.pleat-settings.store');

    Route::delete('/settings/pleat-settings/{pleatSetting}', [SettingsController::class, 'deletePleatSetting'])
        ->name('settings.pleat-settings.delete');

    Route::post('/settings/margin', [SettingsController::class, 'updateMargin'])
        ->name('settings.margin.update');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
