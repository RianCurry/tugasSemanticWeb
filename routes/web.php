<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\Web\AccountController;
use App\Http\Controllers\Web\Admin\AuditLogController;
use App\Http\Controllers\Web\Admin\OntologyController;
use App\Http\Controllers\Web\Admin\PersonController as AdminPersonController;
use App\Http\Controllers\Web\Admin\UserController as AdminUserController;
use App\Http\Controllers\Web\CitizenController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DocumentController;
use App\Http\Controllers\Web\SearchController;
use App\Http\Controllers\Web\SourceController;
use App\Http\Controllers\Web\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search.index');
Route::post('/search', [SearchController::class, 'perform'])
    ->middleware('throttle:search')
    ->name('search.perform');

Route::get('/health', HealthController::class)->name('health');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/citizens/{reference}', [CitizenController::class, 'show'])->name('citizens.show');

    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/history', [DocumentController::class, 'history'])
        ->name('documents.history');

    Route::get('/account', [AccountController::class, 'show'])->name('account.show');

    Route::middleware('can:access-admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::resource('persons', AdminPersonController::class);
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/ontology', [OntologyController::class, 'index'])->name('ontology.index');
        Route::get('/sources', [SourceController::class, 'index'])->name('sources.index');
        Route::get('/status', [StatusController::class, 'show'])->name('status.show');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
