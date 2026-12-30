<?php

use App\Models\AuditLog;
use App\Models\EmergencyContact;
use App\Models\SpillSop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('redirects guests away from emergency SOP and contact routes', function () {
    $contact = EmergencyContact::factory()->create();
    $sop = SpillSop::factory()->create();

    $this->get(route('emergency.index'))->assertRedirect(route('login'));
    $this->post(route('emergency.contacts.store'), [])->assertRedirect(route('login'));
    $this->put(route('emergency.contacts.update', $contact), [])->assertRedirect(route('login'));
    $this->delete(route('emergency.contacts.destroy', $contact))->assertRedirect(route('login'));
    $this->post(route('emergency.sops.store'), [])->assertRedirect(route('login'));
    $this->put(route('emergency.sops.update', $sop), [])->assertRedirect(route('login'));
    $this->delete(route('emergency.sops.destroy', $sop))->assertRedirect(route('login'));
});

it('displays ordered emergency contacts with tel links and ordered spill SOP steps for all roles', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    EmergencyContact::factory()->create([
        'role_title' => 'Komandan ERT Sanoh',
        'phone_number' => '0812-8800-1133',
        'sort_order' => 1,
    ]);
    EmergencyContact::factory()->create([
        'role_title' => 'Pemadam Kebakaran',
        'phone_number' => '113',
        'sort_order' => 2,
    ]);

    SpillSop::factory()->create([
        'step_number' => 1,
        'title' => 'Amankan Area & Evakuasi',
    ]);
    SpillSop::factory()->create([
        'step_number' => 2,
        'title' => 'Identifikasi Bahan & Pakai APD',
    ]);

    $this->actingAs($user)
        ->get(route('emergency.index'))
        ->assertOk()
        ->assertSeeInOrder(['Komandan ERT Sanoh', 'Pemadam Kebakaran'])
        ->assertSee('tel:081288001133', false)
        ->assertSee('tel:113', false)
        ->assertSeeInOrder(['Amankan Area & Evakuasi', 'Identifikasi Bahan & Pakai APD']);
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('allows she and gudang roles to create, update, and delete emergency contacts with audit trail', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    // Create contact
    $this->actingAs($user)
        ->post(route('emergency.contacts.store'), [
            'role_title' => 'Klinik Internal Plant 2',
            'organization' => 'Unit Kesehatan PT Sanoh Indonesia',
            'phone_number' => '021-8900-4455',
            'extension_info' => 'Ext. 220',
            'priority_label' => 'Medis Internal',
            'sort_order' => 7,
            'is_active' => true,
        ])
        ->assertRedirect(route('emergency.index'))
        ->assertSessionHas('status');

    $contact = EmergencyContact::query()->where('role_title', 'Klinik Internal Plant 2')->firstOrFail();
    expect($contact->phone_number)->toBe('021-8900-4455')
        ->and(AuditLog::query()->where('action', 'emergency_contact.created')->where('auditable_id', $contact->id)->exists())->toBeTrue();

    // Update contact
    $this->actingAs($user)
        ->put(route('emergency.contacts.update', $contact), [
            'role_title' => 'Klinik Internal Plant 2 (24 Jam)',
            'organization' => 'Unit Kesehatan PT Sanoh Indonesia',
            'phone_number' => '021-8900-9999',
            'extension_info' => 'Ext. 221',
            'priority_label' => 'Medis Utama',
            'sort_order' => 3,
            'is_active' => true,
        ])
        ->assertRedirect(route('emergency.index'));

    expect($contact->fresh()->phone_number)->toBe('021-8900-9999')
        ->and(AuditLog::query()->where('action', 'emergency_contact.updated')->where('auditable_id', $contact->id)->exists())->toBeTrue();

    // Delete contact
    $this->actingAs($user)
        ->delete(route('emergency.contacts.destroy', $contact))
        ->assertRedirect(route('emergency.index'));

    $this->assertDatabaseMissing('emergency_contacts', ['id' => $contact->id]);
    expect(AuditLog::query()->where('action', 'emergency_contact.deleted')->where('auditable_id', $contact->id)->exists())->toBeTrue();
})->with([
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('allows she and gudang roles to manage spill SOP steps and enforces unique step numbers', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    $existingStep = SpillSop::factory()->create([
        'step_number' => 1,
        'title' => 'Amankan Area',
    ]);

    // Reject duplicate step_number on create
    $this->actingAs($user)
        ->post(route('emergency.sops.store'), [
            'step_number' => 1,
            'title' => 'Duplikat Langkah 1',
            'description' => 'Tidak boleh menimpa langkah 1.',
            'is_active' => true,
        ])
        ->assertSessionHasErrors('step_number');

    // Create new step #7
    $this->actingAs($user)
        ->post(route('emergency.sops.store'), [
            'step_number' => 7,
            'title' => 'Evaluasi Pasca Insiden',
            'description' => 'Lakukan briefing keselamatan dan review HIRADC bersama tim SHE.',
            'is_active' => true,
        ])
        ->assertRedirect(route('emergency.index'));

    $sop = SpillSop::query()->where('step_number', 7)->firstOrFail();
    expect(AuditLog::query()->where('action', 'spill_sop.created')->where('auditable_id', $sop->id)->exists())->toBeTrue();

    // Update keeping its own step_number succeeds
    $this->actingAs($user)
        ->put(route('emergency.sops.update', $sop), [
            'step_number' => 7,
            'title' => 'Evaluasi & Audit Pasca Insiden',
            'description' => 'Review HIRADC dan pembaruan stok Spill Kit.',
            'is_active' => true,
        ])
        ->assertRedirect(route('emergency.index'));

    expect($sop->fresh()->title)->toBe('Evaluasi & Audit Pasca Insiden')
        ->and(AuditLog::query()->where('action', 'spill_sop.updated')->where('auditable_id', $sop->id)->exists())->toBeTrue();

    // Update colliding with existing step #1 fails
    $this->actingAs($user)
        ->put(route('emergency.sops.update', $sop), [
            'step_number' => $existingStep->step_number,
            'title' => 'Tabrakan Langkah',
            'description' => 'Harus ditolak karena nomor langkah sudah dipakai.',
            'is_active' => true,
        ])
        ->assertSessionHasErrors('step_number');

    // Delete SOP step
    $this->actingAs($user)
        ->delete(route('emergency.sops.destroy', $sop))
        ->assertRedirect(route('emergency.index'));

    $this->assertDatabaseMissing('spill_sops', ['id' => $sop->id]);
    expect(AuditLog::query()->where('action', 'spill_sop.deleted')->where('auditable_id', $sop->id)->exists())->toBeTrue();
})->with([
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);
