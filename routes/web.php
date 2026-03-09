<?php

use App\Http\Controllers\DropdownCrudController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonnelCrudController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'superadmin'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'superadmin'])
    ->prefix('personnels')
    ->name('personnels.')
    ->group(function () {
        Route::get('/', [PersonnelCrudController::class, 'index'])->name('index');
        Route::get('/items', [PersonnelCrudController::class, 'items'])->name('items');
        Route::post('/items', [PersonnelCrudController::class, 'store'])->name('store');
        Route::put('/items/{personnelId}', [PersonnelCrudController::class, 'update'])->name('update');
        Route::delete('/items/{personnelId}', [PersonnelCrudController::class, 'destroy'])->name('destroy');
    });

Route::middleware(['auth', 'superadmin'])
    ->prefix('dropdowns')
    ->name('dropdowns.')
    ->group(function () {
        Route::get('/{type}', [DropdownCrudController::class, 'index'])
            ->whereIn('type', ['ranks', 'eligibility-types', 'courses', 'firearms'])
            ->name('index');

        Route::get('/{type}/items', [DropdownCrudController::class, 'items'])
            ->whereIn('type', ['ranks', 'eligibility-types', 'courses', 'firearms'])
            ->name('items');

        Route::post('/{type}/items', [DropdownCrudController::class, 'store'])
            ->whereIn('type', ['ranks', 'eligibility-types', 'courses', 'firearms'])
            ->name('store');

        Route::put('/{type}/items/{id}', [DropdownCrudController::class, 'update'])
            ->whereIn('type', ['ranks', 'eligibility-types', 'courses', 'firearms'])
            ->name('update');

        Route::delete('/{type}/items/{id}', [DropdownCrudController::class, 'destroy'])
            ->whereIn('type', ['ranks', 'eligibility-types', 'courses', 'firearms'])
            ->name('destroy');
    });

require __DIR__.'/auth.php';
