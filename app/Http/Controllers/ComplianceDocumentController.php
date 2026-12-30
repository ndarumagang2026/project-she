<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComplianceDocRequest;
use App\Models\ComplianceDocument;
use App\Services\AuditLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ComplianceDocumentController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $requestedTab = $request->string('tab')->toString();

        $allowedStatuses = [
            ComplianceDocument::STATUS_AKTIF,
            ComplianceDocument::STATUS_AKAN_BERAKHIR,
            ComplianceDocument::STATUS_KEDALUWARSA,
        ];
        $activeStatus = in_array($status, $allowedStatuses, true) ? $status : '';

        $baseQuery = ComplianceDocument::query()
            ->with(['uploader'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $subQuery) use ($like): void {
                    $subQuery
                        ->where('doc_code', 'like', $like)
                        ->orWhere('title', 'like', $like)
                        ->orWhere('registration_number', 'like', $like)
                        ->orWhere('issuer', 'like', $like)
                        ->orWhere('summary', 'like', $like);
                });
            })
            ->when($activeStatus !== '', fn (Builder $query): Builder => $query->where('status', $activeStatus))
            ->orderByRaw("CASE status WHEN 'kedaluwarsa' THEN 0 WHEN 'akan_berakhir' THEN 1 ELSE 2 END")
            ->orderBy('doc_code');

        $perizinanDocuments = (clone $baseQuery)->perizinan()->get();
        $isoDocuments = (clone $baseQuery)->iso()->get();

        $activeTab = in_array($requestedTab, [ComplianceDocument::GROUP_PERIZINAN, ComplianceDocument::GROUP_ISO], true)
            ? $requestedTab
            : ($perizinanDocuments->isEmpty() && $isoDocuments->isNotEmpty()
                ? ComplianceDocument::GROUP_ISO
                : ComplianceDocument::GROUP_PERIZINAN);

        $summary = [
            'total' => ComplianceDocument::query()->count(),
            'perizinan' => ComplianceDocument::query()->perizinan()->count(),
            'iso' => ComplianceDocument::query()->iso()->count(),
            'with_pdf' => ComplianceDocument::query()->whereNotNull('file_path')->count(),
            'attention' => ComplianceDocument::query()
                ->whereIn('status', [ComplianceDocument::STATUS_AKAN_BERAKHIR, ComplianceDocument::STATUS_KEDALUWARSA])
                ->count(),
        ];

        return view('pages.documents.index', [
            'title' => __('tps.documents.title'),
            'perizinanDocuments' => $perizinanDocuments,
            'isoDocuments' => $isoDocuments,
            'activeTab' => $activeTab,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'status' => $activeStatus,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $defaultGroup = in_array($request->string('group')->toString(), [
            ComplianceDocument::GROUP_PERIZINAN,
            ComplianceDocument::GROUP_ISO,
        ], true)
            ? $request->string('group')->toString()
            : ComplianceDocument::GROUP_PERIZINAN;

        return view('pages.documents.create', [
            'title' => __('tps.documents.createTitle'),
            'defaultGroup' => $defaultGroup,
        ]);
    }

    public function store(StoreComplianceDocRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->id;

        $filePath = null;
        if ($request->hasFile('document_file')) {
            $filePath = $request->file('document_file')->store('compliance', 'private');
        }

        try {
            $document = DB::transaction(function () use ($validated, $filePath, $userId): ComplianceDocument {
                $created = ComplianceDocument::query()->create([
                    'doc_group' => $validated['doc_group'],
                    'doc_code' => $validated['doc_code'],
                    'title' => $validated['title'],
                    'registration_number' => $validated['registration_number'],
                    'issuer' => $validated['issuer'],
                    'issue_date' => $validated['issue_date'] ?? null,
                    'valid_until_date' => $validated['valid_until_date'] ?? null,
                    'valid_until_label' => $validated['valid_until_label'],
                    'status' => $validated['status'],
                    'summary' => $validated['summary'],
                    'file_path' => $filePath,
                    'uploaded_by' => $userId,
                ]);

                $this->auditLogService->record(
                    action: 'compliance_document.created',
                    auditable: $created,
                    oldValues: null,
                    newValues: Arr::only($created->toArray(), [
                        'doc_group',
                        'doc_code',
                        'title',
                        'registration_number',
                        'issuer',
                        'status',
                        'valid_until_label',
                        'file_path',
                    ]),
                    userId: $userId,
                );

                return $created;
            });
        } catch (Throwable $exception) {
            if ($filePath !== null) {
                Storage::disk('private')->delete($filePath);
            }

            throw $exception;
        }

        return redirect()
            ->route('documents.index', ['tab' => $document->doc_group])
            ->with('status', __('tps.documents.createdSuccess', ['code' => $document->doc_code]));
    }

    public function show(ComplianceDocument $document): View
    {
        $document->load(['uploader']);

        return view('pages.documents.show', [
            'title' => $document->doc_code.' — '.$document->title,
            'document' => $document,
        ]);
    }

    public function edit(ComplianceDocument $document): View
    {
        return view('pages.documents.edit', [
            'title' => __('tps.documents.editTitle'),
            'document' => $document,
        ]);
    }

    public function update(StoreComplianceDocRequest $request, ComplianceDocument $document): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->id;

        $tracked = [
            'doc_group',
            'doc_code',
            'title',
            'registration_number',
            'issuer',
            'issue_date',
            'valid_until_date',
            'valid_until_label',
            'status',
            'file_path',
        ];
        $oldSnapshot = Arr::only($document->toArray(), $tracked);
        $oldFilePath = $document->file_path;

        $nextFilePath = $oldFilePath;
        $shouldDeleteOldFile = false;
        $uploadedNewFilePath = null;

        if ($request->hasFile('document_file')) {
            $uploadedNewFilePath = $request->file('document_file')->store('compliance', 'private');
            $nextFilePath = $uploadedNewFilePath;
            $shouldDeleteOldFile = $oldFilePath !== null;
        } elseif ($request->boolean('remove_file') && $oldFilePath !== null) {
            $nextFilePath = null;
            $shouldDeleteOldFile = true;
        }

        try {
            DB::transaction(function () use ($document, $validated, $nextFilePath, $userId, $tracked, $oldSnapshot): void {
                $document->update([
                    'doc_group' => $validated['doc_group'],
                    'doc_code' => $validated['doc_code'],
                    'title' => $validated['title'],
                    'registration_number' => $validated['registration_number'],
                    'issuer' => $validated['issuer'],
                    'issue_date' => $validated['issue_date'] ?? null,
                    'valid_until_date' => $validated['valid_until_date'] ?? null,
                    'valid_until_label' => $validated['valid_until_label'],
                    'status' => $validated['status'],
                    'summary' => $validated['summary'],
                    'file_path' => $nextFilePath,
                ]);

                $fresh = $document->fresh();

                $this->auditLogService->record(
                    action: 'compliance_document.updated',
                    auditable: $fresh,
                    oldValues: $oldSnapshot,
                    newValues: Arr::only($fresh->toArray(), $tracked),
                    userId: $userId,
                );
            });
        } catch (Throwable $exception) {
            if ($uploadedNewFilePath !== null) {
                Storage::disk('private')->delete($uploadedNewFilePath);
            }

            throw $exception;
        }

        if ($shouldDeleteOldFile && $oldFilePath !== null) {
            Storage::disk('private')->delete($oldFilePath);
        }

        return redirect()
            ->route('documents.show', $document)
            ->with('status', __('tps.documents.updatedSuccess', ['code' => $document->doc_code]));
    }

    public function destroy(Request $request, ComplianceDocument $document): RedirectResponse
    {
        $docCode = $document->doc_code;
        $group = $document->doc_group;
        $oldSnapshot = Arr::only($document->toArray(), [
            'doc_group',
            'doc_code',
            'title',
            'registration_number',
            'status',
            'file_path',
        ]);

        $document->delete();

        $this->auditLogService->record(
            action: 'compliance_document.deleted',
            auditable: $document,
            oldValues: $oldSnapshot,
            newValues: null,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('documents.index', ['tab' => $group])
            ->with('status', __('tps.documents.deletedSuccess', ['code' => $docCode]));
    }

    public function download(ComplianceDocument $document): StreamedResponse
    {
        if (! $document->file_path || ! Storage::disk('private')->exists($document->file_path)) {
            abort(404);
        }

        $downloadName = Str::slug($document->doc_code.'-'.$document->title).'.pdf';

        return Storage::disk('private')->download($document->file_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
