<?php

use App\Models\AuditLog;
use App\Models\ComplianceDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Helper payload for valid compliance/ISO document create & update requests.
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validComplianceDocPayload(array $overrides = []): array
{
    return array_merge([
        'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
        'doc_code' => 'RINTEK-TPS-2026',
        'title' => 'Rincian Teknis Penyimpanan Limbah B3 Plant Cikarang',
        'registration_number' => 'SK.503/220/DLH-TPSB3/2026',
        'issuer' => 'Dinas Lingkungan Hidup Kabupaten Bekasi',
        'issue_date' => '2026-01-15',
        'valid_until_date' => '2031-01-15',
        'valid_until_label' => '15 Januari 2031',
        'status' => ComplianceDocument::STATUS_AKTIF,
        'summary' => 'Dokumen Rincian Teknis penyimpanan sementara limbah B3 mencakup kode A106d, B105d, B110d, A102d, A108d, dan B107d.',
    ], $overrides);
}

it('redirects guests away from all compliance document routes including private PDF download', function () {
    $document = ComplianceDocument::factory()->create();

    $this->get(route('documents.index'))->assertRedirect(route('login'));
    $this->get(route('documents.create'))->assertRedirect(route('login'));
    $this->get(route('documents.show', $document))->assertRedirect(route('login'));
    $this->get(route('documents.edit', $document))->assertRedirect(route('login'));
    $this->get(route('documents.download', $document))->assertRedirect(route('login'));
    $this->post(route('documents.store'), validComplianceDocPayload())->assertRedirect(route('login'));
});

it('allows super_admin, she, and gudang roles to view both Perizinan and ISO tabs and document details', function (string $role) {
    $user = User::factory()->state(['role' => $role])->create();

    $permit = ComplianceDocument::factory()->create([
        'doc_group' => ComplianceDocument::GROUP_PERIZINAN,
        'doc_code' => 'RINTEK-01',
        'title' => 'Rintek TPS Limbah B3',
    ]);
    $iso = ComplianceDocument::factory()->create([
        'doc_group' => ComplianceDocument::GROUP_ISO,
        'doc_code' => 'ISO-14001',
        'title' => 'Sertifikat ISO 14001:2015',
    ]);

    $this->actingAs($user)
        ->get(route('documents.index'))
        ->assertOk()
        ->assertSee('Rintek TPS Limbah B3')
        ->assertSee('Sertifikat ISO 14001:2015')
        ->assertSee(__('tps.documents.tabPerizinanHeading'))
        ->assertSee(__('tps.documents.tabIsoHeading'));

    $this->actingAs($user)
        ->get(route('documents.show', $permit))
        ->assertOk()
        ->assertSee('Rintek TPS Limbah B3')
        ->assertSee($permit->registration_number);

    $this->actingAs($user)
        ->get(route('documents.show', $iso))
        ->assertOk()
        ->assertSee('Sertifikat ISO 14001:2015');
})->with([
    'super_admin' => User::ROLE_SUPER_ADMIN,
    'she' => User::ROLE_SHE,
    'gudang' => User::ROLE_GUDANG,
]);

it('uploads compliance PDF strictly to private disk (never public), allows secure download, and logs audit', function () {
    Storage::fake('private');
    Storage::fake('public');

    $she = User::factory()->she()->create();
    $pdfContent = "%PDF-1.4\n1 0 obj << >> endobj\ntrailer << >>\n%%EOF";
    $pdfFile = UploadedFile::fake()->createWithContent('rintek-tps-b3.pdf', $pdfContent);

    $response = $this->actingAs($she)
        ->post(route('documents.store'), validComplianceDocPayload([
            'document_file' => $pdfFile,
        ]));

    $document = ComplianceDocument::query()->where('doc_code', 'RINTEK-TPS-2026')->firstOrFail();

    $response->assertRedirect(route('documents.index', ['tab' => ComplianceDocument::GROUP_PERIZINAN]))
        ->assertSessionHas('status');

    expect($document->file_path)->not->toBeNull()
        ->and($document->uploaded_by)->toBe($she->id);

    Storage::disk('private')->assertExists($document->file_path);
    Storage::disk('public')->assertMissing($document->file_path);

    expect(AuditLog::query()->where('action', 'compliance_document.created')->where('auditable_id', $document->id)->exists())->toBeTrue();

    // Authenticated user can download PDF from private disk
    $downloadResponse = $this->actingAs($she)->get(route('documents.download', $document));
    $downloadResponse->assertOk();
    expect($downloadResponse->headers->get('content-type'))->toContain('application/pdf')
        ->and($downloadResponse->streamedContent())->toBe($pdfContent);

    // Document without PDF returns 404 on download
    $docWithoutFile = ComplianceDocument::factory()->create(['file_path' => null]);
    $this->actingAs($she)
        ->get(route('documents.download', $docWithoutFile))
        ->assertNotFound();
});

it('rejects non-PDF files, oversized PDFs, duplicate doc_code, and invalid date ranges', function () {
    Storage::fake('private');

    $she = User::factory()->she()->create();
    ComplianceDocument::factory()->create(['doc_code' => 'ISO-45001']);

    // Non-PDF file
    $nonPdf = UploadedFile::fake()->create('scan.png', 200, 'image/png');
    $this->actingAs($she)
        ->post(route('documents.store'), validComplianceDocPayload(['document_file' => $nonPdf]))
        ->assertSessionHasErrors('document_file');

    // Oversized PDF (> 10240 KB)
    $tooLargePdf = UploadedFile::fake()->create('huge-permit.pdf', 10300, 'application/pdf');
    $this->actingAs($she)
        ->post(route('documents.store'), validComplianceDocPayload(['document_file' => $tooLargePdf]))
        ->assertSessionHasErrors('document_file');

    // Duplicate doc_code
    $this->actingAs($she)
        ->post(route('documents.store'), validComplianceDocPayload(['doc_code' => 'ISO-45001']))
        ->assertSessionHasErrors('doc_code');

    // valid_until_date earlier than issue_date
    $this->actingAs($she)
        ->post(route('documents.store'), validComplianceDocPayload([
            'doc_code' => 'DATE-ERR-01',
            'issue_date' => '2026-06-01',
            'valid_until_date' => '2026-05-01',
        ]))
        ->assertSessionHasErrors('valid_until_date');
});

it('updates compliance document while replacing old private PDF and soft-deletes with audit logs', function () {
    Storage::fake('private');

    $gudang = User::factory()->gudang()->create();
    $oldPath = Storage::disk('private')->putFile('compliance', UploadedFile::fake()->create('old-iso.pdf', 200, 'application/pdf'));

    $document = ComplianceDocument::factory()->create([
        'doc_group' => ComplianceDocument::GROUP_ISO,
        'doc_code' => 'ISO-14001-2015',
        'file_path' => $oldPath,
        'uploaded_by' => $gudang->id,
    ]);

    $replacementPdf = UploadedFile::fake()->create('renewed-iso.pdf', 250, 'application/pdf');

    $this->actingAs($gudang)
        ->put(route('documents.update', $document), validComplianceDocPayload([
            'doc_group' => ComplianceDocument::GROUP_ISO,
            'doc_code' => 'ISO-14001-2015',
            'title' => 'Sertifikat ISO 14001:2015 (Pembaruan)',
            'status' => ComplianceDocument::STATUS_AKAN_BERAKHIR,
            'document_file' => $replacementPdf,
        ]))
        ->assertRedirect(route('documents.show', $document));

    $document->refresh();

    expect($document->title)->toBe('Sertifikat ISO 14001:2015 (Pembaruan)')
        ->and($document->status)->toBe(ComplianceDocument::STATUS_AKAN_BERAKHIR)
        ->and($document->file_path)->not->toBe($oldPath);

    Storage::disk('private')->assertMissing($oldPath);
    Storage::disk('private')->assertExists($document->file_path);

    expect(AuditLog::query()->where('action', 'compliance_document.updated')->where('auditable_id', $document->id)->exists())->toBeTrue();

    // Soft-delete document
    $this->actingAs($gudang)
        ->delete(route('documents.destroy', $document))
        ->assertRedirect(route('documents.index', ['tab' => ComplianceDocument::GROUP_ISO]));

    $this->assertSoftDeleted('compliance_documents', ['id' => $document->id]);
    expect(AuditLog::query()->where('action', 'compliance_document.deleted')->where('auditable_id', $document->id)->exists())->toBeTrue();
});
