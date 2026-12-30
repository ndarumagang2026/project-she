<?php

use App\Helpers\MenuHelper;
use App\Models\AuditLog;
use App\Models\ComplianceDocument;
use App\Models\EmergencyContact;
use App\Models\MsdsDocument;
use App\Models\SpillIncident;
use App\Models\SpillSop;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use App\Services\AuditLogService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds all PT Sanoh TPS Limbah B3 baseline records accurately', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->count())->toBe(3)
        ->and(User::query()->where('email', 'superadmin@sanoh.co.id')->firstOrFail()->isSuperAdmin())->toBeTrue()
        ->and(User::query()->where('email', 'andi.rahmat@sanoh.co.id')->firstOrFail()->isShe())->toBeTrue()
        ->and(User::query()->where('email', 'budi.santoso@sanoh.co.id')->firstOrFail()->isGudang())->toBeTrue();

    expect(StorageZone::query()->count())->toBe(6)
        ->and((float) StorageZone::query()->sum('capacity_kg'))->toBe(8000.0);

    expect(WasteCategory::query()->count())->toBe(6)
        ->and(WasteCategory::query()->pluck('waste_code')->all())
        ->toEqualCanonicalizing(['A106d', 'B105d', 'B110d', 'A102d', 'A108d', 'B107d']);

    $msds = MsdsDocument::query()->featured()->first();
    expect($msds)->not->toBeNull()
        ->and($msds->cas_number)->toBe('7664-93-9')
        ->and($msds->un_number)->toBe('UN 1830')
        ->and($msds->ghs_pictograms)->toBe(['GHS05', 'GHS06'])
        ->and($msds->wasteCategory?->waste_code)->toBe('A106d');

    expect(WasteInventory::query()->stored()->count())->toBe(6)
        ->and((float) WasteInventory::query()->stored()->sum('weight_kg'))->toBe(4850.0)
        ->and(WasteTransaction::query()->where('transaction_type', WasteTransaction::TYPE_IN)->count())->toBe(6);

    $expiring = WasteInventory::query()->with('wasteCategory')->expiringSoon(15)->get();
    expect($expiring)->toHaveCount(1)
        ->and($expiring->first()->wasteCategory->waste_code)->toBe('A106d')
        ->and($expiring->first()->remainingDays())->toBe(11);

    expect(SpillIncident::query()->count())->toBe(2)
        ->and(SpillIncident::query()->where('incident_code', 'SPL-2026-014')->firstOrFail()->status)->toBe(SpillIncident::STATUS_SELESAI)
        ->and(SpillIncident::query()->where('incident_code', 'SPL-2026-015')->firstOrFail()->status)->toBe(SpillIncident::STATUS_DALAM_PENANGANAN);

    expect(EmergencyContact::query()->active()->ordered()->count())->toBe(6)
        ->and(SpillSop::query()->active()->ordered()->pluck('step_number')->all())->toBe([1, 2, 3, 4, 5, 6]);

    expect(ComplianceDocument::query()->perizinan()->count())->toBe(4)
        ->and(ComplianceDocument::query()->iso()->count())->toBe(3);
});

it('shows user management menu only for super admin in MenuHelper', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $she = User::factory()->she()->create();
    $gudang = User::factory()->gudang()->create();

    $this->actingAs($superAdmin);
    $superAdminPaths = collect(MenuHelper::getMenuGroups())->flatMap(fn (array $group) => collect($group['items'])->pluck('path'))->all();
    expect($superAdminPaths)->toContain('/admin/users', '/audit-logs', '/', '/inventories', '/msds', '/spills', '/emergency', '/documents');

    $this->actingAs($she);
    $shePaths = collect(MenuHelper::getMenuGroups())->flatMap(fn (array $group) => collect($group['items'])->pluck('path'))->all();
    expect($shePaths)->not->toContain('/admin/users')
        ->and($shePaths)->toContain('/audit-logs');

    $this->actingAs($gudang);
    $gudangPaths = collect(MenuHelper::getMenuGroups())->flatMap(fn (array $group) => collect($group['items'])->pluck('path'))->all();
    expect($gudangPaths)->not->toContain('/admin/users')
        ->and($gudangPaths)->toContain('/audit-logs');
});

it('records sanitized audit logs via AuditLogService', function () {
    $user = User::factory()->she()->create();
    $zone = StorageZone::factory()->create();

    $this->actingAs($user);

    $service = app(AuditLogService::class);
    $log = $service->record(
        action: 'storage_zone.updated',
        auditable: $zone,
        oldValues: ['capacity_kg' => '1000.00', 'password' => 'secret'],
        newValues: ['capacity_kg' => '1500.00', 'remember_token' => 'token'],
    );

    expect($log)->toBeInstanceOf(AuditLog::class)
        ->and($log->user_id)->toBe($user->id)
        ->and($log->auditable_type)->toBe(StorageZone::class)
        ->and($log->auditable_id)->toBe($zone->id)
        ->and($log->old_values)->toBe(['capacity_kg' => '1000.00'])
        ->and($log->new_values)->toBe(['capacity_kg' => '1500.00']);
});
