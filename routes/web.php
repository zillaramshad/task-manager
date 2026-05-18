<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', function () {
    return redirect('/tasks');
});

// DASHBOARD
Route::get('/dashboard', function () {
    return redirect('/tasks');
})->middleware(['auth', 'verified'])->name('dashboard');

// AUTH PROTECTED ROUTES
Route::middleware(['auth'])->group(function () {

    // TASK CRUD
    Route::resource('tasks', TaskController::class);

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// AUTH ROUTES
require __DIR__.'/auth.php';