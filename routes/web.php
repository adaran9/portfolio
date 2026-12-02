<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Public pages set no cookies at all, so visitors need no cookie consent.
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class, AddQueuedCookiesToResponse::class])
    ->group(function () {
        Route::get('/', [PortfolioController::class, 'home'])->name('home');
        Route::get('/projects/{project}', [PortfolioController::class, 'show'])->name('projects.show');
        Route::view('/privacy', 'privacy', ['profile' => config('portfolio')])->name('privacy');
    });

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function () {
        Route::redirect('/', '/admin/projects');
        Route::resource('projects', ProjectController::class)->except('show');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
    });
});
