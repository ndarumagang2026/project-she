<?php

use App\Models\AuditLog;
use App\Models\MsdsDocument;
use App\Models\SpillIncident;
use App\Models\User;
use App\Models\WasteInventory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests to login when accessing audit logs', function () {
    $this->get(route('audit-logs.index'))
        ->assertRedirect(route('login'));
});

it('blocks inactive users from accessing audit logs', function () {
    $inactive = User::factory()->she()->inactive()->create();

    $this->actingAs($inactive)
        ->get(route('audit-logs.index'))
        ->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang to view audit logs in read-only mode', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    AuditLog::factory()->create([
        'user_id' => $user->id,
        'action' => 'waste_inventory.created',
        'auditable_type' => WasteInventory::class,
        'auditable_id' => 42,
        'old_values' => null,
        'new_values' => ['batch_number' => 'B3-202612-0001', 'status' => 'stored'],
        'ip_address' => '10.10.0.5',
    ]);

    $this->actingAs($user)
        ->get(route('audit-logs.index'))
        ->assertOk()
        ->assertSee(__('tps.auditLogs.readOnlyBadge'))
        ->assertSee('waste_inventory.created')
        ->assertSee('10.10.0.5')
        ->assertSee('ID #42')
        ->assertDontSee('name="_method"');
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('does not expose mutating endpoints on audit logs', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $log = AuditLog::factory()->create(['user_id' => $superAdmin->id]);

    $this->actingAs($superAdmin)->post('/audit-logs', [])->assertStatus(405);
    $this->actingAs($superAdmin)->delete('/audit-logs/'.$log->id)->assertNotFound();
    $this->actingAs($superAdmin)->put('/audit-logs/'.$log->id, [])->assertNotFound();
});

it('filters audit logs by user, action, auditable model, search term, and date range', function () {
    $she = User::factory()->she()->create(['name' => 'Andi Rahmat', 'email' => 'andi.filter@sanoh.co.id']);
    $gudang = User::factory()->gudang()->create(['name' => 'Budi Santoso', 'email' => 'budi.filter@sanoh.co.id']);

    $logInventory = AuditLog::factory()->create([
        'user_id' => $gudang->id,
        'action' => 'waste_inventory.disposed',
        'auditable_type' => WasteInventory::class,
        'auditable_id' => 101,
        'old_values' => ['status' => 'stored'],
        'new_values' => ['status' => 'disposed', 'manifest_number' => 'FES-2026-999'],
        'ip_address' => '192.168.10.21',
        'created_at' => now()->subDays(10),
    ]);

    $logSpill = AuditLog::factory()->create([
        'user_id' => $she->id,
        'action' => 'spill_incident.resolved',
        'auditable_type' => SpillIncident::class,
        'auditable_id' => 202,
        'old_values' => ['status' => 'dalam_penanganan'],
        'new_values' => ['status' => 'selesai'],
        'ip_address' => '192.168.10.55',
        'created_at' => now()->subDay(),
    ]);

    $logMsds = AuditLog::factory()->create([
        'user_id' => $she->id,
        'action' => 'msds_document.created',
        'auditable_type' => MsdsDocument::class,
        'auditable_id' => 303,
        'old_values' => null,
        'new_values' => ['chemical_name' => 'Asam Sulfat'],
        'ip_address' => '192.168.10.88',
        'created_at' => now(),
    ]);

    // Filter by user
    $this->actingAs($she)
        ->get(route('audit-logs.index', ['user_id' => $gudang->id]))
        ->assertOk()
        ->assertSee('ID #101')
        ->assertDontSee('ID #202')
        ->assertDontSee('ID #303');

    // Filter by action
    $this->actingAs($she)
        ->get(route('audit-logs.index', ['action' => 'spill_incident.resolved']))
        ->assertOk()
        ->assertSee('ID #202')
        ->assertDontSee('ID #101')
        ->assertDontSee('ID #303');

    // Filter by auditable model type
    $this->actingAs($she)
        ->get(route('audit-logs.index', ['auditable_type' => MsdsDocument::class]))
        ->assertOk()
        ->assertSee('ID #303')
        ->assertDontSee('ID #101')
        ->assertDontSee('ID #202');

    // Filter by date range
    $this->actingAs($she)
        ->get(route('audit-logs.index', [
            'date_from' => now()->subDays(2)->toDateString(),
            'date_to' => now()->toDateString(),
        ]))
        ->assertOk()
        ->assertSee('ID #202')
        ->assertSee('ID #303')
        ->assertDontSee('ID #101');

    // Filter by search (IP & user name)
    $this->actingAs($she)
        ->get(route('audit-logs.index', ['search' => '192.168.10.55']))
        ->assertOk()
        ->assertSee('ID #202')
        ->assertDontSee('ID #101');

    // Ignores malformed date filters gracefully
    $this->actingAs($she)
        ->get(route('audit-logs.index', ['date_from' => 'not-a-date', 'date_to' => '2026-99-99']))
        ->assertOk()
        ->assertSee('ID #'.$logInventory->auditable_id)
        ->assertSee('ID #'.$logSpill->auditable_id)
        ->assertSee('ID #'.$logMsds->auditable_id);
});

it('paginates audit logs and safely displays logs from soft-deleted users with diff payloads', function () {
    $viewer = User::factory()->she()->create();
    $archivedUser = User::factory()->gudang()->create(['name' => 'Ex Operator TPS']);

    AuditLog::factory()->count(16)->create([
        'user_id' => $viewer->id,
        'action' => 'waste_inventory.updated',
        'auditable_type' => WasteInventory::class,
        'created_at' => now()->subMinutes(5),
    ]);

    AuditLog::factory()->create([
        'user_id' => $archivedUser->id,
        'action' => 'waste_inventory.disposed',
        'auditable_type' => WasteInventory::class,
        'auditable_id' => 777,
        'old_values' => ['status' => 'stored', 'weight_kg' => '250.00'],
        'new_values' => ['status' => 'disposed', 'manifest_number' => 'FES-2026-777'],
        'created_at' => now(),
    ]);

    $archivedUser->delete();

    $response = $this->actingAs($viewer)
        ->get(route('audit-logs.index'))
        ->assertOk()
        ->assertSee('Ex Operator TPS')
        ->assertSee('ID #777')
        ->assertSee('FES-2026-777');

    $auditLogs = $response->viewData('auditLogs');
    expect($auditLogs->perPage())->toBe(15)
        ->and($auditLogs->total())->toBe(17);
});
