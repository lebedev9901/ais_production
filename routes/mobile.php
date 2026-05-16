<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mobile\AuthController;
use App\Http\Controllers\Mobile\TaskAttachmentController;
use App\Http\Controllers\Mobile\TaskController;

Route::prefix('mobile')
    ->name('mobile.')
    ->group(function () {

            Route::get('/', function () {
            return auth()->check()
                ? redirect()->route('mobile.tasks.index')
                : redirect()->route('mobile.login');
        })->name('home');

        Route::get('/login', [AuthController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [AuthController::class, 'login'])
            ->name('login.post');


        Route::middleware(['auth', 'role:worker'])->group(function () {

            Route::get('/dashboard', function () {
                return view('mobile.dashboard');
            })->name('dashboard');

            Route::post('/logout', [AuthController::class, 'logout'])
                ->name('logout');

            
            Route::get('/tasks', [TaskController::class, 'index'])
                ->name('tasks.index');

            Route::get('/tasks/{task}', [TaskController::class, 'show'])
                ->name('tasks.show');

            Route::post('/tasks/{task}/start', [TaskController::class, 'start'])
                ->name('tasks.start');

            Route::post('/tasks/{task}/complete', [TaskController::class, 'complete'])
                ->name('tasks.complete');

            Route::post('/tasks/{task}/attachments', [TaskAttachmentController::class, 'store'])
                ->name('tasks.attachments.store');
            
        });

    });