<?php

use App\Models\AuditLog;
use App\Models\MsdsDocument;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Helper payload for valid MSDS create/update requests.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validMsdsPayload(array $overrides = []): array
{
    return array_merge([
        'chemical_name' => 'Natrium Hidroksida (NaOH 50%)',
        'synonyms' => 'Caustic Soda / Soda Api',
        'chemical_formula' => 'NaOH',
        'molecular_weight' => '40,00 g/mol',
        'cas_number' => '1310-73-2',
        'un_number' => 'UN 1824',
        'signal_word' => MsdsDocument::SIGNAL_BAHAYA,
        'ghs_pictograms' => ['GHS05', 'GHS07'],
        'hazard_statements' => 'H314: Menyebabkan kulit terbakar parah dan kerusakan mata berat.',
        'composition' => 'Natrium Hidroksida 48% - 50%',
        'physical_properties' => [
            'form_color' => 'Cairan jernih tidak berwarna',
            'odor' => 'Tidak berbau',
            'ph' => '> 13,5 (Basa Kuat)',
            'boiling_point' => '145 °C',
            'melting_point' => '12 °C',
            'specific_gravity' => '1,53 g/cm³',
            'solubility' => 'Larut sempurna dalam air (Eksotermis)',
        ],
        'first_aid_measures' => [
            'eye_contact' => 'Bilas mata di Emergency Eye Wash selama 30 menit dan bawa ke IGD.',
            'skin_contact' => 'Bilas kulit di Safety Shower minimal 20 menit.',
            'inhalation' => 'Pindahkan korban ke area berudara segar.',
            'ingestion' => 'Jangan memancing muntah. Segera rujuk ke fasilitas medis.',
        ],
        'required_ppe' => [
            'eye_face' => 'Chemical Splash Goggles + Full Face Shield',
            'hands' => 'Sarung tangan Neoprene / Nitrile tebal',
            'body_feet' => 'Apron PVC tahan bahan kimia dan sepatu boot',
            'respiratory' => 'Respirator partikulat/kabut alkali saat penyemprotan',
        ],
        'storage_incompatibility' => 'Jauhkan dari asam kuat, logam aluminium/seng, dan bahan organik.',
        'neutralizer_agent' => 'Larutan Asam Sitrat / Asam Asetat Encer',
        'is_featured' => true,
    ], $overrides);
}

it('redirects guests away from all MSDS routes including PDF and private download', function () {
    $msd = MsdsDocument::factory()->create();

    $this->get(route('msds.index'))->assertRedirect(route('login'));
    $this->get(route('msds.create'))->assertRedirect(route('login'));
    $this->get(route('msds.show', $msd))->assertRedirect(route('login'));
    $this->get(route('msds.pdf', $msd))->assertRedirect(route('login'));
    $this->get(route('msds.download', $msd))->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang roles to access MSDS index and detail', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();
    $msd = MsdsDocument::factory()->create(['chemical_name' => 'Asam Klorida (HCl 32%)']);

    $this->actingAs($user)
        ->get(route('msds.index'))
        ->assertOk()
        ->assertSee('Asam Klorida (HCl 32%)');

    $this->actingAs($user)
        ->get(route('msds.show', $msd))
        ->assertOk()
        ->assertSee('Asam Klorida (HCl 32%)')
        ->assertSee(__('tps.msds.section1Title'))
        ->assertSee(__('tps.msds.section5Title'));
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('creates an MSDS with structured GHS/P3K/APD data, stores supplier PDF on private disk only, updates featured flag, and logs audit', function () {
    Storage::fake('private');
    Storage::fake('public');

    $she = User::factory()->she()->create();
    $category = WasteCategory::factory()->create(['waste_code' => 'A106d']);
    $previousFeatured = MsdsDocument::factory()->featured()->create();

    $pdfFile = UploadedFile::fake()->create('naoh-msds.pdf', 512, 'application/pdf');

    $response = $this->actingAs($she)
        ->post(route('msds.store'), validMsdsPayload([
            'waste_category_id' => $category->id,
            'msds_file' => $pdfFile,
        ]));

    $created = MsdsDocument::query()->where('cas_number', '1310-73-2')->firstOrFail();

    $response->assertRedirect(route('msds.show', $created))
        ->assertSessionHas('status');

    expect($created->chemical_name)->toBe('Natrium Hidroksida (NaOH 50%)')
        ->and($created->ghs_pictograms)->toBe(['GHS05', 'GHS07'])
        ->and($created->physical_properties['ph'])->toBe('> 13,5 (Basa Kuat)')
        ->and($created->first_aid_measures['eye_contact'])->toContain('Emergency Eye Wash')
        ->and($created->required_ppe['hands'])->toContain('Neoprene')
        ->and($created->is_featured)->toBeTrue()
        ->and($created->file_path)->not->toBeNull()
        ->and($previousFeatured->fresh()->is_featured)->toBeFalse();

    Storage::disk('private')->assertExists($created->file_path);
    Storage::disk('public')->assertMissing($created->file_path);

    expect(AuditLog::query()->where('action', 'msds_document.created')->where('auditable_id', $created->id)->exists())->toBeTrue();
});

it('rejects non-PDF files and PDF files larger than 10 MB when uploading MSDS', function () {
    Storage::fake('private');

    $she = User::factory()->she()->create();

    // Non-PDF file
    $nonPdf = UploadedFile::fake()->create('malware.txt', 100, 'text/plain');
    $this->actingAs($she)
        ->post(route('msds.store'), validMsdsPayload(['msds_file' => $nonPdf]))
        ->assertSessionHasErrors('msds_file');

    // Oversized PDF (> 10240 KB)
    $tooLargePdf = UploadedFile::fake()->create('huge-msds.pdf', 10245, 'application/pdf');
    $this->actingAs($she)
        ->post(route('msds.store'), validMsdsPayload(['msds_file' => $tooLargePdf]))
        ->assertSessionHasErrors('msds_file');

    expect(MsdsDocument::query()->count())->toBe(0);
});

it('updates and soft-deletes MSDS documents while cleaning up replaced private PDF files and logging audits', function () {
    Storage::fake('private');

    $gudang = User::factory()->gudang()->create();
    $oldPath = Storage::disk('private')->putFile('msds', UploadedFile::fake()->create('old.pdf', 200, 'application/pdf'));

    $msd = MsdsDocument::factory()->create([
        'file_path' => $oldPath,
        'created_by' => $gudang->id,
    ]);

    $replacementPdf = UploadedFile::fake()->create('new-supplier.pdf', 300, 'application/pdf');

    $this->actingAs($gudang)
        ->put(route('msds.update', $msd), validMsdsPayload([
            'chemical_name' => 'Asam Nitrat Pekat (HNO3)',
            'cas_number' => '7697-37-2',
            'msds_file' => $replacementPdf,
        ]))
        ->assertRedirect(route('msds.show', $msd));

    $msd->refresh();

    expect($msd->chemical_name)->toBe('Asam Nitrat Pekat (HNO3)')
        ->and($msd->file_path)->not->toBe($oldPath)
        ->and($msd->updated_by)->toBe($gudang->id);

    Storage::disk('private')->assertMissing($oldPath);
    Storage::disk('private')->assertExists($msd->file_path);

    expect(AuditLog::query()->where('action', 'msds_document.updated')->where('auditable_id', $msd->id)->exists())->toBeTrue();

    $this->actingAs($gudang)
        ->delete(route('msds.destroy', $msd))
        ->assertRedirect(route('msds.index'));

    $this->assertSoftDeleted('msds_documents', ['id' => $msd->id]);
    expect(AuditLog::query()->where('action', 'msds_document.deleted')->where('auditable_id', $msd->id)->exists())->toBeTrue();
});

it('generates summary MSDS PDF and downloads original supplier PDF securely from private disk', function () {
    Storage::fake('private');

    $she = User::factory()->she()->create();
    $pdfContent = "%PDF-1.4\n1 0 obj << >> endobj\ntrailer << >>\n%%EOF";
    $storedPath = 'msds/supplier-h2so4.pdf';
    Storage::disk('private')->put($storedPath, $pdfContent);

    $msdWithFile = MsdsDocument::factory()->create([
        'chemical_name' => 'Asam Sulfat Pekat',
        'file_path' => $storedPath,
        'created_by' => $she->id,
    ]);

    $msdWithoutFile = MsdsDocument::factory()->create([
        'file_path' => null,
        'created_by' => $she->id,
    ]);

    // Summary PDF generated by DomPDF
    $summaryResponse = $this->actingAs($she)->get(route('msds.pdf', $msdWithFile));
    $summaryResponse->assertOk();
    expect($summaryResponse->headers->get('content-type'))->toContain('application/pdf')
        ->and(str_starts_with($summaryResponse->getContent(), '%PDF-'))->toBeTrue();

    // Private original PDF download
    $downloadResponse = $this->actingAs($she)->get(route('msds.download', $msdWithFile));
    $downloadResponse->assertOk();
    expect($downloadResponse->headers->get('content-type'))->toContain('application/pdf')
        ->and($downloadResponse->streamedContent())->toBe($pdfContent);

    // Missing attachment returns 404
    $this->actingAs($she)
        ->get(route('msds.download', $msdWithoutFile))
        ->assertNotFound();
});
