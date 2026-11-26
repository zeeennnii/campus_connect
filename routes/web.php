<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventModerationController;
use App\Http\Controllers\Admin\LocationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventParticipationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile-photos/{user}', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('events/joined', [DashboardController::class, 'joined'])->name('events.joined');
    Route::get('events/created', [DashboardController::class, 'created'])->name('events.created');
    Route::resource('events', EventController::class);

    Route::patch('events/{event}/cancel', [EventController::class, 'cancel'])
        ->name('events.cancel');

    Route::post('events/{event}/join', [EventParticipationController::class, 'join'])
        ->name('events.join');

    Route::delete('events/{event}/leave', [EventParticipationController::class, 'leave'])
        ->name('events.leave');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class)
            ->except(['show', 'create']);

        Route::resource('locations', LocationController::class)
            ->except(['show', 'create']);

        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/create/{role}', [UserController::class, 'create'])->whereIn('role', ['admin', 'student'])->name('users.create');
        Route::post('users/create/{role}', [UserController::class, 'store'])->whereIn('role', ['admin', 'student'])->name('users.store');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::patch('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('events', [EventModerationController::class, 'index'])
            ->name('events.index');

        Route::get('events/{event}', [EventModerationController::class, 'show'])
            ->name('events.show');

        Route::patch('events/{event}/cancel', [EventModerationController::class, 'cancel'])
            ->name('events.cancel');

        Route::delete('events/{event}', [EventModerationController::class, 'destroy'])
            ->name('events.destroy');
    });

require __DIR__.'/auth.php';
