<?php

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('forbids she and gudang roles from accessing user management routes', function (string $factoryState) {
    $actor = User::factory()->{$factoryState}()->create();
    $target = User::factory()->gudang()->create();

    $this->actingAs($actor)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($actor)->get(route('admin.users.create'))->assertForbidden();
    $this->actingAs($actor)->post(route('admin.users.store'), [
        'name' => 'Unauthorized Attempt',
        'email' => 'unauth@sanoh.co.id',
        'department' => 'SHE-HRGA',
        'role' => User::ROLE_GUDANG,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertForbidden();
    $this->actingAs($actor)->get(route('admin.users.edit', $target))->assertForbidden();
    $this->actingAs($actor)->put(route('admin.users.update', $target), [
        'name' => 'Changed',
        'email' => $target->email,
        'department' => $target->department,
        'role' => User::ROLE_SHE,
    ])->assertForbidden();
    $this->actingAs($actor)->patch(route('admin.users.toggle-status', $target))->assertForbidden();
    $this->actingAs($actor)->delete(route('admin.users.destroy', $target))->assertForbidden();
})->with([
    'she' => ['she'],
    'gudang' => ['gudang'],
]);

it('allows super admin to list, search, and filter users by role and status', function () {
    $superAdmin = User::factory()->superAdmin()->create([
        'name' => 'Admin Utama',
        'email' => 'admin.utama@sanoh.co.id',
        'employee_id' => 'SNH-0001',
    ]);
    $sheUser = User::factory()->she()->create([
        'name' => 'Andi Rahmat',
        'email' => 'andi.rahmat@sanoh.co.id',
        'employee_id' => 'SNH-1024',
        'is_active' => true,
    ]);
    $inactiveGudang = User::factory()->gudang()->inactive()->create([
        'name' => 'Budi Santoso',
        'email' => 'budi.santoso@sanoh.co.id',
        'employee_id' => 'SNH-2041',
    ]);

    $this->actingAs($superAdmin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('Admin Utama')
        ->assertSee('Andi Rahmat')
        ->assertSee('Budi Santoso');

    $this->actingAs($superAdmin)
        ->get(route('admin.users.index', ['search' => 'SNH-1024']))
        ->assertOk()
        ->assertSee('Andi Rahmat')
        ->assertDontSee('Budi Santoso');

    $this->actingAs($superAdmin)
        ->get(route('admin.users.index', ['role' => User::ROLE_SHE]))
        ->assertOk()
        ->assertSee('Andi Rahmat')
        ->assertDontSee('Budi Santoso');

    $this->actingAs($superAdmin)
        ->get(route('admin.users.index', ['status' => 'inactive']))
        ->assertOk()
        ->assertSee('Budi Santoso')
        ->assertDontSee('Andi Rahmat');
});

it('allows super admin to create a new user and logs the sanitized creation', function () {
    $superAdmin = User::factory()->superAdmin()->create();

    $this->actingAs($superAdmin)
        ->get(route('admin.users.create'))
        ->assertOk();

    $response = $this->actingAs($superAdmin)->post(route('admin.users.store'), [
        'name' => 'Rina Kartika',
        'email' => 'Rina.Kartika@sanoh.co.id',
        'employee_id' => 'SNH-3005',
        'department' => 'SHE-HRGA',
        'role' => User::ROLE_SHE,
        'is_active' => true,
        'password' => 'StrongPass123',
        'password_confirmation' => 'StrongPass123',
    ]);

    $response->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('status');

    $created = User::query()->where('email', 'rina.kartika@sanoh.co.id')->first();
    expect($created)->not->toBeNull()
        ->and($created->name)->toBe('Rina Kartika')
        ->and($created->employee_id)->toBe('SNH-3005')
        ->and($created->role)->toBe(User::ROLE_SHE)
        ->and($created->is_active)->toBeTrue()
        ->and(Hash::check('StrongPass123', $created->password))->toBeTrue();

    $log = AuditLog::query()
        ->where('action', 'user.created')
        ->where('auditable_id', $created->id)
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->user_id)->toBe($superAdmin->id)
        ->and($log->new_values)->not->toHaveKey('password');
});

it('validates unique email, employee id, and valid role when creating a user', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $existing = User::factory()->she()->create([
        'email' => 'existing@sanoh.co.id',
        'employee_id' => 'SNH-9999',
    ]);

    $response = $this->actingAs($superAdmin)
        ->from(route('admin.users.create'))
        ->post(route('admin.users.store'), [
            'name' => 'Duplicate Test',
            'email' => $existing->email,
            'employee_id' => $existing->employee_id,
            'department' => 'SHE-HRGA',
            'role' => 'invalid_role',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

    $response->assertRedirect(route('admin.users.create'))
        ->assertSessionHasErrors(['email', 'employee_id', 'role', 'password']);
});

it('allows super admin to edit another user without overwriting password when left blank', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $target = User::factory()->gudang()->create([
        'name' => 'Operator Awal',
        'email' => 'operator@sanoh.co.id',
        'employee_id' => 'SNH-2200',
        'password' => 'original-pass-123',
    ]);

    $this->actingAs($superAdmin)
        ->get(route('admin.users.edit', $target))
        ->assertOk()
        ->assertSee($target->email);

    $response = $this->actingAs($superAdmin)->put(route('admin.users.update', $target), [
        'name' => 'Operator Senior',
        'email' => 'operator@sanoh.co.id',
        'employee_id' => 'SNH-2200',
        'department' => 'SHE-HRGA',
        'role' => User::ROLE_SHE,
        'is_active' => true,
        'password' => '',
        'password_confirmation' => '',
    ]);

    $response->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('status');

    $target->refresh();
    expect($target->name)->toBe('Operator Senior')
        ->and($target->role)->toBe(User::ROLE_SHE)
        ->and(Hash::check('original-pass-123', $target->password))->toBeTrue();

    $log = AuditLog::query()
        ->where('action', 'user.updated')
        ->where('auditable_id', $target->id)
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->old_values['role'])->toBe(User::ROLE_GUDANG)
        ->and($log->new_values['role'])->toBe(User::ROLE_SHE);
});

it('allows super admin to toggle another user status and blocks deactivated user from logging in', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $target = User::factory()->gudang()->create([
        'is_active' => true,
        'password' => 'operator-pass-123',
    ]);

    $this->actingAs($superAdmin)
        ->patch(route('admin.users.toggle-status', $target))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('status');

    expect($target->fresh()->is_active)->toBeFalse();

    $log = AuditLog::query()
        ->where('action', 'user.status_toggled')
        ->where('auditable_id', $target->id)
        ->first();

    expect($log)->not->toBeNull()
        ->and($log->old_values)->toBe(['is_active' => true])
        ->and($log->new_values)->toBe(['is_active' => false]);

    $this->actingAs($superAdmin)->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => $target->email,
        'password' => 'operator-pass-123',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('prevents super admin from deactivating, demoting, or deleting their own account', function () {
    $superAdmin = User::factory()->superAdmin()->create([
        'is_active' => true,
    ]);

    $this->actingAs($superAdmin)
        ->patch(route('admin.users.toggle-status', $superAdmin))
        ->assertForbidden();

    $this->actingAs($superAdmin)
        ->from(route('admin.users.edit', $superAdmin))
        ->put(route('admin.users.update', $superAdmin), [
            'name' => $superAdmin->name,
            'email' => $superAdmin->email,
            'employee_id' => $superAdmin->employee_id,
            'department' => $superAdmin->department,
            'role' => User::ROLE_SHE,
            'is_active' => false,
        ])
        ->assertRedirect(route('admin.users.edit', $superAdmin))
        ->assertSessionHasErrors(['is_active', 'role']);

    $this->actingAs($superAdmin)
        ->delete(route('admin.users.destroy', $superAdmin))
        ->assertForbidden();

    $superAdmin->refresh();
    expect($superAdmin->is_active)->toBeTrue()
        ->and($superAdmin->role)->toBe(User::ROLE_SUPER_ADMIN)
        ->and($superAdmin->trashed())->toBeFalse();
});

it('allows super admin to soft-delete another user and records an audit log', function () {
    $superAdmin = User::factory()->superAdmin()->create();
    $target = User::factory()->gudang()->create();

    $this->actingAs($superAdmin)
        ->delete(route('admin.users.destroy', $target))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('status');

    expect($target->fresh()->trashed())->toBeTrue();

    expect(AuditLog::query()
        ->where('action', 'user.deleted')
        ->where('auditable_id', $target->id)
        ->exists())->toBeTrue();
});
