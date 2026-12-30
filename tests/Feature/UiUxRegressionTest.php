<?php

use App\Models\AuditLog;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('renders TailAdmin sidebar active state without hover auto-open/close', function (): void {
    $user = User::factory()->she()->create();

    $response = $this->actingAs($user)->get(route('inventories.index'));

    $response
        ->assertOk()
        ->assertSee('menu-item-active', false)
        ->assertSee('aria-current="page"', false)
        ->assertDontSee('@mouseenter', false)
        ->assertDontSee('setHovered', false);
});

it('renders dismissible alerts with close buttons for flash notifications', function (): void {
    $user = User::factory()->she()->create();

    $response = $this->actingAs($user)
        ->withSession(['status' => 'Data berhasil disimpan.'])
        ->get(route('inventories.index'));

    $response
        ->assertOk()
        ->assertSee('data-slot="alert"', false)
        ->assertSee('Data berhasil disimpan.')
        ->assertSee('aria-label="'.__('tps.common.close').'"', false)
        ->assertSee('x-on:click="open = false"', false);
});

it('uses TailAdmin select dropdowns instead of raw select tags on TPS pages', function (): void {
    $admin = User::factory()->superAdmin()->create();

    $routes = [
        route('inventories.index'),
        route('inventories.create'),
        route('msds.index'),
        route('msds.create'),
        route('spills.index'),
        route('documents.index'),
        route('documents.create'),
        route('admin.users.index'),
        route('admin.users.create'),
        route('audit-logs.index'),
    ];

    foreach ($routes as $url) {
        $this->actingAs($admin)
            ->get($url)
            ->assertOk()
            ->assertSee('data-slot="select"', false)
            ->assertSee('data-slot="select-trigger"', false)
            ->assertDontSee('<select', false);
    }
});

it('supports DataTable sorting, per-page selection, and ignores invalid sort columns', function (): void {
    $admin = User::factory()->superAdmin()->create();
    $category = WasteCategory::factory()->create();
    $zone = StorageZone::factory()->create();

    $light = WasteInventory::factory()->create([
        'waste_category_id' => $category->id,
        'storage_zone_id' => $zone->id,
        'batch_number' => 'B3-202612-0001',
        'weight_kg' => 50,
    ]);
    $heavy = WasteInventory::factory()->create([
        'waste_category_id' => $category->id,
        'storage_zone_id' => $zone->id,
        'batch_number' => 'B3-202612-0002',
        'weight_kg' => 500,
    ]);

    $this->actingAs($admin)
        ->get(route('inventories.index', ['sort' => 'weight_kg', 'direction' => 'desc', 'per_page' => 25]))
        ->assertOk()
        ->assertSeeInOrder([$heavy->batch_number, $light->batch_number])
        ->assertSee('Menampilkan 1–2 dari 2 data');

    // Invalid sort column must fall back safely without SQL errors
    $this->actingAs($admin)
        ->get(route('inventories.index', ['sort' => 'nonexistent_col; DROP TABLE users;--']))
        ->assertOk();

    AuditLog::query()->create([
        'user_id' => $admin->id,
        'action' => 'auth.login',
        'ip_address' => '127.0.0.1',
    ]);

    $this->actingAs($admin)
        ->get(route('audit-logs.index', ['sort' => 'created_at', 'direction' => 'asc', 'per_page' => 25]))
        ->assertOk()
        ->assertSee('Menampilkan 1–1 dari 1 data');

    $userCount = User::query()->count();

    $this->actingAs($admin)
        ->get(route('admin.users.index', ['sort' => 'name', 'direction' => 'asc', 'per_page' => 25]))
        ->assertOk()
        ->assertSee("Menampilkan 1–{$userCount} dari {$userCount} data");
});
