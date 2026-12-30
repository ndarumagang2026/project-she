<?php

use App\Models\ComplianceDocument;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use App\Services\DashboardMetricsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests away from dashboard and global search', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('global.search', ['q' => 'A106d']))->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang roles to access dashboard and global search', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee(__('tps.dashboard.welcomeTitle'));

    $this->actingAs($user)
        ->get(route('global.search'))
        ->assertOk()
        ->assertSee(__('tps.search.title'));
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('renders seeded KPI metrics, occupancy gauge, urgent expiring batch, featured MSDS, and charts on dashboard', function () {
    $this->seed(DatabaseSeeder::class);

    $sheUser = User::query()->where('email', 'andi.rahmat@sanoh.co.id')->firstOrFail();

    $response = $this->actingAs($sheUser)
        ->get(route('dashboard'))
        ->assertOk();

    /** @var array<string, mixed> $metrics */
    $metrics = $response->viewData('metrics');

    expect($metrics['kpi']['total_weight_kg'])->toBe(4850.0)
        ->and($metrics['kpi']['capacity_kg'])->toBe(8000.0)
        ->and($metrics['kpi']['occupancy_percentage'])->toBe(60.6)
        ->and($metrics['kpi']['remaining_capacity_kg'])->toBe(3150.0)
        ->and($metrics['kpi']['occupancy_status'])->toBe('aman')
        ->and($metrics['kpi']['total_categories'])->toBe(6)
        ->and($metrics['kpi']['categories_with_msds'])->toBe(1)
        ->and($metrics['kpi']['expiring_count'])->toBe(1)
        ->and($metrics['kpi']['most_urgent_batch']['waste_code'])->toBe('A106d')
        ->and($metrics['kpi']['most_urgent_batch']['remaining_days'])->toBe(11)
        ->and($metrics['kpi']['compliance_status'])->toBe(ComplianceDocument::STATUS_AKTIF)
        ->and($metrics['kpi']['compliance_aktif_count'])->toBe(7)
        ->and($metrics['featured_msds']->cas_number)->toBe('7664-93-9')
        ->and($metrics['recent_inventories'])->toHaveCount(5)
        ->and($metrics['recent_inventories']->first()->wasteCategory->waste_code)->toBe('A106d')
        ->and($metrics['compliance_summary'])->toHaveCount(4)
        ->and($metrics['weekly_balance']['categories'])->toHaveCount(7)
        ->and($metrics['weekly_balance']['data'])->toHaveCount(7);

    $response
        ->assertSee('4.850')
        ->assertSee('60.6%')
        ->assertSee('8.000')
        ->assertSee('A106d')
        ->assertSee('7664-93-9')
        ->assertSee('Soda Ash')
        ->assertSee('data-dashboard-chart="tps-weekly-balance"', false)
        ->assertSee('data-dashboard-chart="tps-occupancy-gauge"', false);
});

it('calculates stored weight, occupancy, and <= 15 day expiry threshold while excluding disposed batches', function () {
    $user = User::factory()->gudang()->create();
    $zone = StorageZone::factory()->create(['capacity_kg' => 2000.00]);
    $urgentCategory = WasteCategory::factory()->create([
        'waste_code' => 'A106d',
        'max_storage_days' => 90,
    ]);
    $safeCategory = WasteCategory::factory()->create([
        'waste_code' => 'B105d',
        'max_storage_days' => 180,
    ]);

    // Exactly 15 days remaining -> MUST trigger alert
    $urgentBatch = WasteInventory::factory()->create([
        'waste_category_id' => $urgentCategory->id,
        'storage_zone_id' => $zone->id,
        'weight_kg' => 500.00,
        'entry_date' => now()->subDays(75)->startOfDay(),
        'max_expiry_date' => now()->addDays(15)->startOfDay(),
        'status' => WasteInventory::STATUS_STORED,
        'recorded_by' => $user->id,
    ]);

    // 16 days remaining -> must NOT trigger alert
    WasteInventory::factory()->create([
        'waste_category_id' => $safeCategory->id,
        'storage_zone_id' => $zone->id,
        'weight_kg' => 1000.00,
        'entry_date' => now()->subDays(164)->startOfDay(),
        'max_expiry_date' => now()->addDays(16)->startOfDay(),
        'status' => WasteInventory::STATUS_STORED,
        'recorded_by' => $user->id,
    ]);

    // Disposed batch expiring in 3 days -> must be excluded from both weight & alert
    WasteInventory::factory()->disposed()->create([
        'waste_category_id' => $urgentCategory->id,
        'storage_zone_id' => $zone->id,
        'weight_kg' => 400.00,
        'entry_date' => now()->subDays(87)->startOfDay(),
        'max_expiry_date' => now()->addDays(3)->startOfDay(),
        'recorded_by' => $user->id,
    ]);

    $metrics = app(DashboardMetricsService::class)->getDashboardMetrics();

    expect($metrics['kpi']['total_weight_kg'])->toBe(1500.0)
        ->and($metrics['kpi']['capacity_kg'])->toBe(2000.0)
        ->and($metrics['kpi']['occupancy_percentage'])->toBe(75.0)
        ->and($metrics['kpi']['occupancy_status'])->toBe('waspada')
        ->and($metrics['kpi']['stored_batch_count'])->toBe(2)
        ->and($metrics['kpi']['expiring_count'])->toBe(1)
        ->and($metrics['kpi']['most_urgent_batch']['id'])->toBe($urgentBatch->id)
        ->and($metrics['kpi']['most_urgent_batch']['remaining_days'])->toBe(15);
});

it('aggregates only incoming waste transactions from the last 7 days for weekly balance chart', function () {
    $user = User::factory()->gudang()->create();
    $inventory = WasteInventory::factory()->create(['recorded_by' => $user->id]);

    // Today (index 6)
    WasteTransaction::factory()->create([
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_IN,
        'weight_kg' => 300.00,
        'transaction_date' => now()->toDateString(),
        'created_by' => $user->id,
    ]);

    // 3 days ago (index 3)
    WasteTransaction::factory()->create([
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_IN,
        'weight_kg' => 450.50,
        'transaction_date' => now()->subDays(3)->toDateString(),
        'created_by' => $user->id,
    ]);

    // 6 days ago (index 0 — boundary inside 7-day window)
    WasteTransaction::factory()->create([
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_IN,
        'weight_kg' => 149.50,
        'transaction_date' => now()->subDays(6)->toDateString(),
        'created_by' => $user->id,
    ]);

    // 7 days ago (outside 7-day window -> excluded)
    WasteTransaction::factory()->create([
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_IN,
        'weight_kg' => 999.00,
        'transaction_date' => now()->subDays(7)->toDateString(),
        'created_by' => $user->id,
    ]);

    // Outgoing transaction today -> excluded
    WasteTransaction::factory()->create([
        'waste_inventory_id' => $inventory->id,
        'transaction_type' => WasteTransaction::TYPE_OUT,
        'weight_kg' => 250.00,
        'transaction_date' => now()->toDateString(),
        'created_by' => $user->id,
    ]);

    $weekly = app(DashboardMetricsService::class)->getDashboardMetrics()['weekly_balance'];

    expect($weekly['total_kg'])->toBe(900.0)
        ->and($weekly['data'])->toBe([149.5, 0.0, 0.0, 450.5, 0.0, 0.0, 300.0]);
});

it('prioritizes expired and expiring compliance document status in KPI aggregation', function () {
    $she = User::factory()->she()->create();

    ComplianceDocument::factory()->create([
        'status' => ComplianceDocument::STATUS_AKTIF,
        'uploaded_by' => $she->id,
    ]);
    ComplianceDocument::factory()->create([
        'status' => ComplianceDocument::STATUS_AKAN_BERAKHIR,
        'uploaded_by' => $she->id,
    ]);

    $service = app(DashboardMetricsService::class);
    expect($service->getDashboardMetrics()['kpi']['compliance_status'])
        ->toBe(ComplianceDocument::STATUS_AKAN_BERAKHIR);

    ComplianceDocument::factory()->create([
        'status' => ComplianceDocument::STATUS_KEDALUWARSA,
        'uploaded_by' => $she->id,
    ]);

    expect($service->getDashboardMetrics()['kpi']['compliance_status'])
        ->toBe(ComplianceDocument::STATUS_KEDALUWARSA);
});

it('returns cross-module results for global search queries and handles empty or unmatched terms', function () {
    $this->seed(DatabaseSeeder::class);

    $user = User::query()->where('email', 'budi.santoso@sanoh.co.id')->firstOrFail();

    // 1. Cross-module match on waste code A106d (Inventory + MSDS + Compliance Rintek + Spill)
    $acidResponse = $this->actingAs($user)
        ->get(route('global.search', ['q' => 'A106d']))
        ->assertOk()
        ->assertSee('B3-202610-0001')
        ->assertSee('7664-93-9')
        ->assertSee('RINTEK-TPS-B3')
        ->assertSee('SPL-2026-014');

    $acidResults = $acidResponse->viewData('results');
    expect($acidResults['counts']['inventories'])->toBe(1)
        ->and($acidResults['counts']['msds'])->toBe(1)
        ->and($acidResults['counts']['compliance'])->toBe(1)
        ->and($acidResults['counts']['spills'])->toBe(1)
        ->and($acidResults['counts']['total'])->toBe(4);

    // 2. MSDS CAS number lookup
    $this->actingAs($user)
        ->get(route('global.search', ['q' => '7664-93-9']))
        ->assertOk()
        ->assertSee('Asam Sulfat Pekat');

    // 3. Compliance / ISO lookup
    $this->actingAs($user)
        ->get(route('global.search', ['q' => 'ISO 14001']))
        ->assertOk()
        ->assertSee('CERT-EMS-ID-884120');

    // 4. Spill incident code lookup
    $this->actingAs($user)
        ->get(route('global.search', ['q' => 'SPL-2026-015']))
        ->assertOk()
        ->assertSee('Hendra Wijaya');

    // 5. Empty query shows prompt state with 0 results
    $emptyResponse = $this->actingAs($user)
        ->get(route('global.search', ['q' => '']))
        ->assertOk()
        ->assertSee(__('tps.search.promptTitle'));
    expect($emptyResponse->viewData('results')['counts']['total'])->toBe(0);

    // 6. Unmatched query shows empty state
    $unmatchedResponse = $this->actingAs($user)
        ->get(route('global.search', ['q' => 'KODE-TIDAK-ADA-999']))
        ->assertOk()
        ->assertSee(__('tps.search.emptyTitle'));
    expect($unmatchedResponse->viewData('results')['counts']['total'])->toBe(0);
});
