<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WorkshopController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AdminRegistrationController;

// Public Workshop Images
Route::get('/storage/workshops/{filename}', function (string $filename) {

    abort_unless(
        preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $filename),
        404
    );

    $path = 'workshops/' . $filename;

    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);

})->name('workshop.image');

    // Public Workshop Images
Route::get('/storage/workshops/{filename}', function (string $filename) {

    $path = 'workshops/' . $filename;

    abort_unless(Storage::disk('public')->exists($path), 404);

    return Storage::disk('public')->response($path);

})->where('filename', '[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)')
  ->name('workshop.image');

// Public Routes
Route::get('/', [PublicController::class, 'index'])
    ->name('home');

Route::get('/workshop/{workshop}', [PublicController::class, 'show'])
    ->name('workshop.detail');

// Workshop Registration
Route::get('/workshop/{workshop}/register',
    [RegistrationController::class, 'create'])
    ->name('registration.create');

Route::post('/workshop/{workshop}/register',
    [RegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('registration.store');

Route::get('/registration/success',
    [RegistrationController::class, 'success'])
    ->name('registration.success');

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.process');

});

// Admin Routes
Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Export PDF Workshop
        Route::get('/workshops/export-pdf',
            [WorkshopController::class, 'exportPdf'])
            ->name('workshops.export-pdf');

        // CRUD Workshop
        Route::resource('workshops', WorkshopController::class);

        // Export PDF Peserta
        Route::get('/registrations/export-pdf',
            [AdminRegistrationController::class, 'exportPdf'])
            ->name('registrations.export-pdf');

        // Management Peserta
        Route::resource(
            'registrations',
            AdminRegistrationController::class
        )->only([
            'index',
            'show',
            'destroy'
        ]);

    });

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');