<?php

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('redirects guests to login on protected routes', function (string $uri) {
    $this->get($uri)->assertRedirect(route('login'));
})->with([
    'dashboard' => ['/'],
    'profile' => ['/profile'],
    'user management' => ['/admin/users'],
]);

it('renders the login page without public signup links', function () {
    $response = $this->get(route('login'));

    $response->assertOk()
        ->assertSee(__('tps.auth.loginHeading'))
        ->assertDontSee('/signup');
});

it('allows active users of any role to log in and records an audit log', function (string $factoryState) {
    $user = User::factory()->{$factoryState}()->create([
        'password' => 'secret-pass-123',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'secret-pass-123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);

    expect(AuditLog::query()
        ->where('user_id', $user->id)
        ->where('action', 'auth.login')
        ->exists())->toBeTrue();
})->with([
    'super_admin' => ['superAdmin'],
    'she' => ['she'],
    'gudang' => ['gudang'],
]);

it('redirects already authenticated users away from login page', function () {
    $user = User::factory()->she()->create();

    $this->actingAs($user)
        ->get(route('login'))
        ->assertRedirect(route('dashboard'));
});

it('rejects login with invalid credentials', function () {
    $user = User::factory()->she()->create([
        'password' => 'correct-password',
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('rejects inactive users from logging in', function () {
    $inactiveUser = User::factory()->she()->inactive()->create([
        'password' => 'secret-pass-123',
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $inactiveUser->email,
        'password' => 'secret-pass-123',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => __('tps.auth.inactiveAccount')]);
    $this->assertGuest();
});

it('forces logout when an authenticated user is deactivated mid-session', function () {
    $user = User::factory()->gudang()->create(['is_active' => true]);

    $this->actingAs($user);
    $user->update(['is_active' => false]);

    $response = $this->get(route('dashboard'));

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email' => __('tps.auth.inactiveAccount')]);
    $this->assertGuest();
});

it('logs out an authenticated user and records an audit log', function () {
    $user = User::factory()->she()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();

    expect(AuditLog::query()
        ->where('user_id', $user->id)
        ->where('action', 'auth.logout')
        ->exists())->toBeTrue();
});

it('allows authenticated users of any role to view and update their profile and password', function (string $factoryState) {
    $user = User::factory()->{$factoryState}()->create([
        'name' => 'Nama Lama',
        'password' => 'old-password-123',
    ]);

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee($user->email);

    $this->actingAs($user)
        ->patch(route('profile.update'), [
            'name' => 'Nama Diperbarui',
        ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('status');

    expect($user->fresh()->name)->toBe('Nama Diperbarui');

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'old-password-123',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('password_status');

    expect(Hash::check('new-secure-password', $user->fresh()->password))->toBeTrue();
})->with([
    'super_admin' => ['superAdmin'],
    'she' => ['she'],
    'gudang' => ['gudang'],
]);

it('rejects password update when current password is incorrect', function () {
    $user = User::factory()->she()->create([
        'password' => 'old-password-123',
    ]);

    $response = $this->actingAs($user)
        ->from(route('profile.edit'))
        ->put(route('profile.password.update'), [
            'current_password' => 'not-the-right-password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ]);

    $response->assertRedirect(route('profile.edit'))
        ->assertSessionHasErrors('current_password');

    expect(Hash::check('old-password-123', $user->fresh()->password))->toBeTrue();
});
