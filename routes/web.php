<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\OfficerController;
use App\Http\Controllers\Web\ReportController;

/*
|--------------------------------------------------------------------------
| Rutas Web — Panel Institucional Blade
|--------------------------------------------------------------------------
*/

// Redirigir raíz al login
Route::get('/', fn() => redirect()->route('login'));

// ── Auth (públicas) ──────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout.post');

// ── Rutas protegidas ─────────────────────────────────────────
Route::middleware(\App\Http\Middleware\WebAuthMiddleware::class)
    ->prefix('web')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');

    // Usuarios
    Route::get('/users',             [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create',      [UserController::class, 'create'])->name('users.create');
    Route::post('/users',            [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit',   [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}',        [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}',     [UserController::class, 'deactivate'])->name('users.deactivate');

    // Oficiales
    Route::get('/officers',                   [OfficerController::class, 'index'])->name('officers.index');
    Route::put('/officers/{id}/assign',       [OfficerController::class, 'assignUnit'])->name('officers.assign');
    Route::put('/officers/{id}/promote',      [OfficerController::class, 'promote'])->name('officers.promote');

    // Reportes
    Route::get('/reports',              [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create',       [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports',             [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{id}',         [ReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{id}/approve', [ReportController::class, 'approve'])->name('reports.approve');
    Route::put('/reports/{id}/close',   [ReportController::class, 'close'])->name('reports.close');
    Route::put('/reports/{id}/reject',  [ReportController::class, 'reject'])->name('reports.reject');
});
