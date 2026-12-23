<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\ApiAuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\Search\CitizenSearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('api.health');

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [ApiAuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('api.auth.login');

    Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->group(function (): void {
        Route::post('/logout', [ApiAuthController::class, 'logout'])->name('api.auth.logout');
        Route::get('/me', [ApiAuthController::class, 'me'])->name('api.auth.me');
    });
});

Route::middleware(['auth:sanctum', 'active', 'throttle:search'])->group(function (): void {
    Route::post('/search/citizens', CitizenSearchController::class)
        ->name('api.search.citizens');
});

Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->group(function (): void {
    Route::get('/documents/{document}', [DocumentController::class, 'show'])
        ->name('api.documents.show');
    Route::get('/documents/{document}/history', [DocumentController::class, 'history'])
        ->name('api.documents.history');
});

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class)->name('api.v1.health');

    Route::prefix('auth')->group(function (): void {
        Route::post('/login', [ApiAuthController::class, 'login'])
            ->middleware('throttle:login')
            ->name('api.v1.auth.login');

        Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->group(function (): void {
            Route::post('/logout', [ApiAuthController::class, 'logout'])->name('api.v1.auth.logout');
            Route::get('/me', [ApiAuthController::class, 'me'])->name('api.v1.auth.me');
        });
    });

    Route::middleware(['auth:sanctum', 'active', 'throttle:api'])->group(function (): void {
        Route::get('/user', function (Request $request) {
            return $request->user();
        })->name('api.v1.user');

        Route::post('/search/citizens', CitizenSearchController::class)
            ->middleware('throttle:search')
            ->name('api.v1.search.citizens');

        Route::get('/documents/{document}', [DocumentController::class, 'show'])
            ->name('api.v1.documents.show');

        Route::get('/documents/{document}/history', [DocumentController::class, 'history'])
            ->name('api.v1.documents.history');

        Route::prefix('admin')->middleware('can:access-admin')->group(function (): void {
            Route::get('/users', [AdminUserController::class, 'index'])
                ->name('api.v1.admin.users.index');
        });
    });
});
