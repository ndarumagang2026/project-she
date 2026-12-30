<?php

use App\Models\AuditLog;
use App\Models\SpillIncident;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Helper payload for valid spill report submissions.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validSpillPayload(array $overrides = []): array
{
    return array_merge([
        'chemical_name' => 'Asam Sulfat Pekat (H2SO4 98%) - Kode A106d',
        'location_detail' => 'Zona A-01 (Rak Asam Korosif)',
        'estimated_volume_liters' => 12.5,
        'volume_label' => '± 12,5 Liter',
        'severity' => SpillIncident::SEVERITY_SEDANG,
        'reporter_name' => 'Budi Santoso (Operator Gudang)',
        'chronology' => 'Keran transfer drum bocor saat proses pengecekan rutin, tertampung sebagian di secondary containment.',
        'status' => SpillIncident::STATUS_DALAM_PENANGANAN,
    ], $overrides);
}

it('redirects guests away from all spill routes including private evidence photo and PDF report', function () {
    $spill = SpillIncident::factory()->create();

    $this->get(route('spills.index'))->assertRedirect(route('login'));
    $this->get(route('spills.create'))->assertRedirect(route('login'));
    $this->get(route('spills.show', $spill))->assertRedirect(route('login'));
    $this->get(route('spills.evidence', $spill))->assertRedirect(route('login'));
    $this->get(route('spills.pdf', $spill))->assertRedirect(route('login'));
    $this->post(route('spills.store'), validSpillPayload())->assertRedirect(route('login'));
    $this->patch(route('spills.resolve', $spill), ['corrective_action' => 'Sudah dinetralisir dan dibersihkan.'])
        ->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang roles to access spill index, create, and show views', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();
    $spill = SpillIncident::factory()->create(['chemical_name' => 'Oli Bekas B105d']);

    $this->actingAs($user)
        ->get(route('spills.index'))
        ->assertOk()
        ->assertSee('Oli Bekas B105d');

    $this->actingAs($user)
        ->get(route('spills.create'))
        ->assertOk()
        ->assertSee(__('tps.spills.createTitle'));

    $this->actingAs($user)
        ->get(route('spills.show', $spill))
        ->assertOk()
        ->assertSee($spill->incident_code)
        ->assertSee('Oli Bekas B105d');
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('enforces the K3 DLH reporting rule accurately at 20.00 L vs 20.01 L and darurat_tinggi severity', function () {
    $gudang = User::factory()->gudang()->create();
    $category = WasteCategory::factory()->create(['waste_code' => 'A106d']);
    $zone = StorageZone::factory()->create(['code' => 'Zona A-01']);

    // Case 1: Exactly 20.00 L with severity sedang -> NOT required DLH
    $this->actingAs($gudang)
        ->post(route('spills.store'), validSpillPayload([
            'waste_category_id' => $category->id,
            'storage_zone_id' => $zone->id,
            'estimated_volume_liters' => 20.00,
            'volume_label' => null,
            'severity' => SpillIncident::SEVERITY_SEDANG,
        ]))
        ->assertRedirect();

    $atThreshold = SpillIncident::query()->orderBy('id')->firstOrFail();
    expect($atThreshold->incident_code)->toBe('SPL-'.now()->format('Y').'-001')
        ->and((float) $atThreshold->estimated_volume_liters)->toBe(20.0)
        ->and($atThreshold->requires_dlh_report)->toBeFalse()
        ->and($atThreshold->volume_label)->toBe('± 20 Liter');

    // Case 2: 20.01 L with severity sedang -> REQUIRED DLH
    $this->actingAs($gudang)
        ->post(route('spills.store'), validSpillPayload([
            'estimated_volume_liters' => 20.01,
            'severity' => SpillIncident::SEVERITY_SEDANG,
        ]))
        ->assertRedirect();

    $aboveThreshold = SpillIncident::query()->orderByDesc('id')->firstOrFail();
    expect($aboveThreshold->incident_code)->toBe('SPL-'.now()->format('Y').'-002')
        ->and($aboveThreshold->requires_dlh_report)->toBeTrue();

    $this->actingAs($gudang)
        ->get(route('spills.show', $aboveThreshold))
        ->assertOk()
        ->assertSee(__('tps.spills.dlhBannerTitle'));

    // Case 3: Small volume (5.00 L) but severity darurat_tinggi -> REQUIRED DLH
    $this->actingAs($gudang)
        ->post(route('spills.store'), validSpillPayload([
            'estimated_volume_liters' => 5.00,
            'severity' => SpillIncident::SEVERITY_DARURAT_TINGGI,
        ]))
        ->assertRedirect();

    $highSeverity = SpillIncident::query()->orderByDesc('id')->firstOrFail();
    expect($highSeverity->incident_code)->toBe('SPL-'.now()->format('Y').'-003')
        ->and($highSeverity->requires_dlh_report)->toBeTrue();

    expect(AuditLog::query()->where('action', 'spill_incident.created')->count())->toBe(3);
});

it('stores spill evidence photos strictly on private disk, serves them to authenticated users, and rejects invalid uploads', function () {
    Storage::fake('private');
    Storage::fake('public');

    $she = User::factory()->she()->create();

    // Reject non-image file
    $pdfFile = UploadedFile::fake()->create('not-an-image.pdf', 100, 'application/pdf');
    $this->actingAs($she)
        ->post(route('spills.store'), validSpillPayload(['evidence_photo' => $pdfFile]))
        ->assertSessionHasErrors('evidence_photo');

    // Reject oversized image (> 5120 KB)
    $oversizedImage = UploadedFile::fake()->image('huge.jpg')->size(5200);
    $this->actingAs($she)
        ->post(route('spills.store'), validSpillPayload(['evidence_photo' => $oversizedImage]))
        ->assertSessionHasErrors('evidence_photo');

    // Accept valid PNG evidence photo
    $validPhoto = UploadedFile::fake()->image('spill-evidence.png', 400, 300);
    $this->actingAs($she)
        ->post(route('spills.store'), validSpillPayload(['evidence_photo' => $validPhoto]))
        ->assertRedirect();

    $incident = SpillIncident::query()->firstOrFail();
    expect($incident->evidence_photo_path)->not->toBeNull();

    Storage::disk('private')->assertExists($incident->evidence_photo_path);
    Storage::disk('public')->assertMissing($incident->evidence_photo_path);

    // Authenticated user can preview evidence photo
    $this->actingAs($she)
        ->get(route('spills.evidence', $incident))
        ->assertOk();

    // Deleting incident removes private evidence photo and records audit log
    $photoPath = $incident->evidence_photo_path;
    $this->actingAs($she)
        ->delete(route('spills.destroy', $incident))
        ->assertRedirect(route('spills.index'));

    Storage::disk('private')->assertMissing($photoPath);
    expect(AuditLog::query()->where('action', 'spill_incident.deleted')->where('auditable_id', $incident->id)->exists())->toBeTrue();
});

it('requires corrective_action when resolving a spill incident, transitions status cleanly, prevents double resolution, and generates PDF report', function () {
    $she = User::factory()->she()->create();
    $incident = SpillIncident::factory()->create([
        'status' => SpillIncident::STATUS_DILAPORKAN,
        'corrective_action' => null,
        'resolved_at' => null,
        'resolved_by' => null,
    ]);

    // Transition dilaporkan -> dalam_penanganan
    $this->actingAs($she)
        ->patch(route('spills.in-progress', $incident))
        ->assertRedirect(route('spills.show', $incident));

    expect($incident->fresh()->status)->toBe(SpillIncident::STATUS_DALAM_PENANGANAN);

    // Reject empty corrective_action
    $this->actingAs($she)
        ->patch(route('spills.resolve', $incident), ['corrective_action' => ''])
        ->assertSessionHasErrors('corrective_action');

    expect($incident->fresh()->status)->toBe(SpillIncident::STATUS_DALAM_PENANGANAN);

    // Resolve with valid corrective_action
    $actionText = 'Area dibendung absorbent boom, dinetralisir menggunakan Soda Ash hingga pH 7, dikemas sebagai limbah B110d, dan Spill Kit diisi ulang.';
    $this->actingAs($she)
        ->patch(route('spills.resolve', $incident), ['corrective_action' => $actionText])
        ->assertRedirect(route('spills.show', $incident))
        ->assertSessionHas('status');

    $incident->refresh();
    expect($incident->status)->toBe(SpillIncident::STATUS_SELESAI)
        ->and($incident->corrective_action)->toBe($actionText)
        ->and($incident->resolved_at)->not->toBeNull()
        ->and($incident->resolved_by)->toBe($she->id);

    expect(AuditLog::query()->where('action', 'spill_incident.resolved')->where('auditable_id', $incident->id)->exists())->toBeTrue();

    // Prevent double resolution
    $this->actingAs($she)
        ->patch(route('spills.resolve', $incident), ['corrective_action' => 'Percobaan penutupan ulang kedua kalinya.'])
        ->assertSessionHasErrors('status');

    // Generate Berita Acara PDF
    $pdfResponse = $this->actingAs($she)->get(route('spills.pdf', $incident));
    $pdfResponse->assertOk();
    expect($pdfResponse->headers->get('content-type'))->toContain('application/pdf')
        ->and(str_starts_with($pdfResponse->getContent(), '%PDF-'))->toBeTrue();
});
