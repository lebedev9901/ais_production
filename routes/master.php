<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Master\AuthController;
use App\Http\Controllers\Master\DashboardController;
use App\Http\Controllers\Master\ProductionTaskController;
use App\Http\Controllers\Master\TeamController;
use App\Http\Controllers\Master\WorkerStatsController;


Route::prefix('master')
    ->name('master.')
    ->group(function () {

        Route::get('/', function () {
            return auth()->check()
                ? redirect()->route('master.dashboard')
                : redirect()->route('master.login');
        })->name('home');

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.post');

        

        Route::middleware(['auth', 'role:master'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            Route::get('/tasks', [ProductionTaskController::class, 'index'])
                ->name('tasks.index');

            Route::get('/tasks/create', [ProductionTaskController::class, 'create'])
                ->name('tasks.create');

            Route::post('/tasks', [ProductionTaskController::class, 'store'])
                ->name('tasks.store');

            Route::get('/tasks/{task}', [ProductionTaskController::class, 'show'])
                ->name('tasks.show');

            Route::post('/tasks/{task}/assign-worker', [ProductionTaskController::class, 'assignWorker'])
                ->name('tasks.assign-worker');

            Route::post('/tasks/{task}/return', [ProductionTaskController::class, 'returnTask'])
                ->name('tasks.return');

            Route::post('/tasks/{task}/close', [ProductionTaskController::class, 'close'])
                ->name('tasks.close');

            Route::get('/workers/stats', [WorkerStatsController::class, 'index'])
                ->name('workers.stats');
            
            Route::get('/board', [ProductionTaskController::class, 'board'])
               ->name('tasks.board');
            
            Route::post('/tasks/{task}/status', [ProductionTaskController::class, 'updateStatus'])
                ->name('tasks.update-status');

            Route::get('/teams', [TeamController::class, 'index'])
                ->name('teams.index');

            Route::get('/teams/create', [TeamController::class, 'create'])
                ->name('teams.create');

            Route::post('/teams', [TeamController::class, 'store'])
                ->name('teams.store');
        });
    });