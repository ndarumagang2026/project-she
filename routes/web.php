<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ComplianceDocumentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmergencySopController;
use App\Http\Controllers\MsdsDocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpillIncidentController;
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

    Route::resource('spills', SpillIncidentController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::patch('/spills/{spill}/in-progress', [SpillIncidentController::class, 'markInProgress'])
        ->name('spills.in-progress');
    Route::patch('/spills/{spill}/resolve', [SpillIncidentController::class, 'resolve'])
        ->name('spills.resolve');
    Route::get('/spills/{spill}/evidence', [SpillIncidentController::class, 'evidence'])
        ->name('spills.evidence');
    Route::get('/spills/{spill}/pdf', [SpillIncidentController::class, 'pdf'])
        ->name('spills.pdf');

    Route::get('/emergency', [EmergencySopController::class, 'index'])
        ->name('emergency.index');
    Route::post('/emergency/contacts', [EmergencySopController::class, 'storeContact'])
        ->name('emergency.contacts.store');
    Route::put('/emergency/contacts/{contact}', [EmergencySopController::class, 'updateContact'])
        ->name('emergency.contacts.update');
    Route::delete('/emergency/contacts/{contact}', [EmergencySopController::class, 'destroyContact'])
        ->name('emergency.contacts.destroy');
    Route::post('/emergency/sops', [EmergencySopController::class, 'storeSop'])
        ->name('emergency.sops.store');
    Route::put('/emergency/sops/{sop}', [EmergencySopController::class, 'updateSop'])
        ->name('emergency.sops.update');
    Route::delete('/emergency/sops/{sop}', [EmergencySopController::class, 'destroySop'])
        ->name('emergency.sops.destroy');

    Route::resource('documents', ComplianceDocumentController::class);
    Route::get('/documents/{document}/download', [ComplianceDocumentController::class, 'download'])
        ->name('documents.download');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');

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
