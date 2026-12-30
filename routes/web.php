<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MsdsDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WasteInventoryController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [DashboardController::class, 'globalSearch'])->name('global.search');

    Route::resource('inventories', WasteInventoryController::class);
    Route::post('/inventories/{inventory}/dispose', [WasteInventoryController::class, 'dispose'])
        ->name('inventories.dispose');
    Route::get('/inventories/{inventory}/label-pdf', [WasteInventoryController::class, 'labelPdf'])
        ->name('inventories.label-pdf');

    Route::resource('msds', MsdsDocumentController::class)->parameters(['msds' => 'msd']);
    Route::get('/msds/{msd}/pdf', [MsdsDocumentController::class, 'pdf'])
        ->name('msds.pdf');
    Route::get('/msds/{msd}/download', [MsdsDocumentController::class, 'downloadOriginal'])
        ->name('msds.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

Route::middleware(['auth', 'active', 'role:super_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('users', UserManagementController::class)->except(['show']);
        Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])
            ->name('users.toggle-status');
    });
