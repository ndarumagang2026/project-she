<?php

use App\Models\AuditLog;
use App\Models\MsdsDocument;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests away from inventory routes including dispose and label pdf', function () {
    $inventory = WasteInventory::factory()->create();

    $this->get(route('inventories.index'))->assertRedirect(route('login'));
    $this->get(route('inventories.create'))->assertRedirect(route('login'));
    $this->get(route('inventories.show', $inventory))->assertRedirect(route('login'));
    $this->get(route('inventories.label-pdf', $inventory))->assertRedirect(route('login'));
    $this->post(route('inventories.dispose', $inventory), [])->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang roles to access inventory index and create form', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    $this->actingAs($user)
        ->get(route('inventories.index'))
        ->assertOk()
        ->assertSee(__('tps.inventories.title'));

    $this->actingAs($user)
        ->get(route('inventories.create'))
        ->assertOk()
        ->assertSee(__('tps.inventories.createTitle'));
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('records incoming waste batch, auto-generates sequential batch numbers, computes max_expiry_date, creates IN transaction, and logs audit trail', function () {
    $gudang = User::factory()->gudang()->create();
    $zone = StorageZone::factory()->create(['code' => 'Zona A-01']);
    $acidCategory = WasteCategory::factory()->create([
        'waste_code' => 'A106d',
        'name' => 'Asam Sulfat Bekas',
        'hazard_characteristic' => 'Korosif',
        'max_storage_days' => 90,
    ]);
    $oilCategory = WasteCategory::factory()->create([
        'waste_code' => 'B105d',
        'name' => 'Oli Bekas',
        'hazard_characteristic' => 'Mudah Terbakar',
        'max_storage_days' => 180,
    ]);
    $msds = MsdsDocument::factory()->create(['waste_category_id' => $acidCategory->id]);

    $entryDate = now()->subDays(10)->toDateString();
    $expectedPrefix = 'B3-'.now()->subDays(10)->format('Ym').'-';

    $this->actingAs($gudang)
        ->post(route('inventories.store'), [
            'waste_category_id' => $acidCategory->id,
            'storage_zone_id' => $zone->id,
            'msds_document_id' => $msds->id,
            'weight_kg' => 425.50,
            'package_count' => 2,
            'package_type' => 'Drum HDPE',
            'entry_date' => $entryDate,
            'notes' => 'Dari proses pickling line 1',
        ])
        ->assertRedirect(route('inventories.index'))
        ->assertSessionHas('status');

    $first = WasteInventory::query()->firstOrFail();

    expect($first->batch_number)->toBe($expectedPrefix.'0001')
        ->and($first->status)->toBe(WasteInventory::STATUS_STORED)
        ->and((float) $first->weight_kg)->toBe(425.5)
        ->and($first->entry_date->toDateString())->toBe($entryDate)
        ->and($first->max_expiry_date->toDateString())->toBe(now()->subDays(10)->addDays(90)->toDateString())
        ->and($first->recorded_by)->toBe($gudang->id);

    $this->assertDatabaseHas('waste_transactions', [
        'waste_inventory_id' => $first->id,
        'transaction_type' => WasteTransaction::TYPE_IN,
        'weight_kg' => 425.50,
        'created_by' => $gudang->id,
    ]);

    $this->assertDatabaseHas('audit_logs', [
        'user_id' => $gudang->id,
        'action' => 'waste_inventory.created',
        'auditable_id' => $first->id,
    ]);

    // Second batch in same month increments suffix to 0002 with 180-day expiry
    $this->actingAs($gudang)
        ->post(route('inventories.store'), [
            'waste_category_id' => $oilCategory->id,
            'storage_zone_id' => $zone->id,
            'weight_kg' => 600,
            'package_count' => 3,
            'package_type' => 'Drum Besi',
            'entry_date' => $entryDate,
        ])
        ->assertRedirect(route('inventories.index'));

    $second = WasteInventory::query()->orderByDesc('id')->firstOrFail();

    expect($second->batch_number)->toBe($expectedPrefix.'0002')
        ->and($second->max_expiry_date->toDateString())->toBe(now()->subDays(10)->addDays(180)->toDateString());
});

it('filters inventories by hazard characteristic, storage zone, status, and search query', function () {
    $she = User::factory()->she()->create();
    $zoneA = StorageZone::factory()->create(['code' => 'Zona A-01']);
    $zoneB = StorageZone::factory()->create(['code' => 'Zona B-02']);
    $corrosive = WasteCategory::factory()->create(['waste_code' => 'A106d', 'hazard_characteristic' => 'Korosif']);
    $flammable = WasteCategory::factory()->create(['waste_code' => 'B105d', 'hazard_characteristic' => 'Mudah Terbakar']);

    $acidBatch = WasteInventory::factory()->create([
        'batch_number' => 'B3-202612-0101',
        'waste_category_id' => $corrosive->id,
        'storage_zone_id' => $zoneA->id,
        'status' => WasteInventory::STATUS_STORED,
        'recorded_by' => $she->id,
    ]);

    $oilBatch = WasteInventory::factory()->disposed()->create([
        'batch_number' => 'B3-202612-0202',
        'waste_category_id' => $flammable->id,
        'storage_zone_id' => $zoneB->id,
        'recorded_by' => $she->id,
    ]);

    $this->actingAs($she)
        ->get(route('inventories.index', ['hazard' => 'Korosif']))
        ->assertOk()
        ->assertSee($acidBatch->batch_number)
        ->assertDontSee($oilBatch->batch_number);

    $this->actingAs($she)
        ->get(route('inventories.index', ['zone' => $zoneB->id, 'status' => WasteInventory::STATUS_DISPOSED]))
        ->assertOk()
        ->assertSee($oilBatch->batch_number)
        ->assertDontSee($acidBatch->batch_number);

    $this->actingAs($she)
        ->get(route('inventories.index', ['search' => 'A106d']))
        ->assertOk()
        ->assertSee($acidBatch->batch_number)
        ->assertDontSee($oilBatch->batch_number);
});

it('disposes a stored batch with Festronik manifest, records OUT transaction and audit log, and rejects duplicate disposal', function () {
    $she = User::factory()->she()->create();
    $inventory = WasteInventory::factory()->create([
        'weight_kg' => 750.00,
        'status' => WasteInventory::STATUS_STORED,
        'recorded_by' => $she->id,
    ]);

    $disposalDate = now()->toDateString();

    $this->actingAs($she)
        ->post(route('inventories.dispose', $inventory), [
            'festronik_manifest_no' => 'FES-2026-99001',
            'transporter_name' => 'PT Prasadha Pamunah Limbah Industri (PPLI)',
            'transaction_date' => $disposalDate,
            'notes' => 'Armada B 9012 KXA',
        ])
        ->assertRedirect(route('inventories.index'))
        ->assertSessionHas('status');

    $inventory->refresh();

    expect($inventory->status)->toBe(WasteInventory::STATUS_DISPOSED)
        ->and($inventory->manifest_number)->toBe('FES-2026-99001')
        ->and($inventory->disposed_at)->not->toBeNull();

    $this->assertDatabaseHas('waste_transactions', [
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_OUT,
        'weight_kg' => 750.00,
        'festronik_manifest_no' => 'FES-2026-99001',
        'transporter_name' => 'PT Prasadha Pamunah Limbah Industri (PPLI)',
        'created_by' => $she->id,
    ]);

    expect(AuditLog::query()->where('action', 'waste_inventory.disposed')->where('auditable_id', $inventory->id)->exists())->toBeTrue();

    // Attempt double disposal -> MUST be rejected without creating a second OUT transaction
    $this->actingAs($she)
        ->from(route('inventories.index'))
        ->post(route('inventories.dispose', $inventory), [
            'festronik_manifest_no' => 'FES-2026-DUPLICATE',
            'transporter_name' => 'PT Pengangkut Lain',
            'transaction_date' => $disposalDate,
        ])
        ->assertRedirect(route('inventories.index'))
        ->assertSessionHasErrors('status');

    expect(WasteTransaction::query()
        ->where('waste_inventory_id', $inventory->id)
        ->where('transaction_type', WasteTransaction::TYPE_OUT)
        ->count())->toBe(1);

    // Editing a disposed batch is also blocked
    $this->actingAs($she)
        ->get(route('inventories.edit', $inventory))
        ->assertRedirect(route('inventories.show', $inventory))
        ->assertSessionHasErrors('status');
});

it('generates a valid B3 packaging label PDF response', function () {
    $gudang = User::factory()->gudang()->create();
    $inventory = WasteInventory::factory()->create(['recorded_by' => $gudang->id]);

    $response = $this->actingAs($gudang)
        ->get(route('inventories.label-pdf', $inventory));

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf')
        ->and(str_starts_with($response->getContent(), '%PDF-'))->toBeTrue();
});
