<?php

use App\Http\Controllers\Admin\AdminUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductionTaskController;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

            Route::get('/', function () {
            return auth()->check()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('admin.login');
        })->name('home');

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.post');


        Route::middleware(['auth', 'role:admin'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

            Route::get('/users', [AdminUserController::class, 'index'])
                ->name('users.index');

            Route::get('/users/create', [AdminUserController::class, 'create'])
                ->name('users.create');

            Route::post('/users', [AdminUserController::class, 'store'])
                ->name('users.store');

            Route::get('/tasks', [ProductionTaskController::class, 'index'])
                ->name('tasks.index');

            Route::get('/tasks/create', [ProductionTaskController::class, 'create'])
                ->name('tasks.create');

            Route::post('/tasks', [ProductionTaskController::class, 'store'])
                ->name('tasks.store');
        });

    });