<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMsdsRequest;
use App\Models\MsdsDocument;
use App\Models\WasteCategory;
use App\Services\AuditLogService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class MsdsDocumentController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $signalWord = $request->string('signal_word')->toString();
        $categoryId = $request->integer('category');

        $allowedSignals = [MsdsDocument::SIGNAL_BAHAYA, MsdsDocument::SIGNAL_PERINGATAN];
        $activeSignal = in_array($signalWord, $allowedSignals, true) ? $signalWord : '';

        $msdsDocuments = MsdsDocument::query()
            ->with(['wasteCategory', 'creator'])
            ->withCount('wasteInventories')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $subQuery) use ($like): void {
                    $subQuery
                        ->where('chemical_name', 'like', $like)
                        ->orWhere('synonyms', 'like', $like)
                        ->orWhere('chemical_formula', 'like', $like)
                        ->orWhere('cas_number', 'like', $like)
                        ->orWhere('un_number', 'like', $like)
                        ->orWhere('neutralizer_agent', 'like', $like)
                        ->orWhereHas('wasteCategory', function (Builder $catQuery) use ($like): void {
                            $catQuery
                                ->where('waste_code', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        });
                });
            })
            ->when($activeSignal !== '', fn (Builder $query): Builder => $query->where('signal_word', $activeSignal))
            ->when($categoryId > 0, fn (Builder $query): Builder => $query->where('waste_category_id', $categoryId))
            ->orderByDesc('is_featured')
            ->orderBy('chemical_name')
            ->paginate(9)
            ->withQueryString();

        $featuredMsds = MsdsDocument::query()
            ->with(['wasteCategory'])
            ->featured()
            ->latest('updated_at')
            ->first();

        $summary = [
            'total' => MsdsDocument::query()->count(),
            'danger' => MsdsDocument::query()->where('signal_word', MsdsDocument::SIGNAL_BAHAYA)->count(),
            'with_pdf' => MsdsDocument::query()->whereNotNull('file_path')->count(),
            'categories_covered' => MsdsDocument::query()->whereNotNull('waste_category_id')->distinct('waste_category_id')->count('waste_category_id'),
        ];

        return view('pages.msds.index', [
            'title' => __('tps.msds.title'),
            'msdsDocuments' => $msdsDocuments,
            'featuredMsds' => $featuredMsds,
            'summary' => $summary,
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'filters' => [
                'search' => $search,
                'signal_word' => $activeSignal,
                'category' => $categoryId > 0 ? $categoryId : null,
            ],
        ]);
    }

    public function create(): View
    {
        return view('pages.msds.create', [
            'title' => __('tps.msds.createTitle'),
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'ghsPictograms' => MsdsDocument::GHS_PICTOGRAMS,
        ]);
    }

    public function store(StoreMsdsRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->id;

        $filePath = null;
        if ($request->hasFile('msds_file')) {
            $filePath = $request->file('msds_file')->store('msds', 'private');
        }

        try {
            $msd = DB::transaction(function () use ($validated, $filePath, $userId): MsdsDocument {
                $isFeatured = (bool) ($validated['is_featured'] ?? false);

                if ($isFeatured) {
                    MsdsDocument::query()->where('is_featured', true)->update(['is_featured' => false]);
                }

                $created = MsdsDocument::query()->create([
                    'waste_category_id' => $validated['waste_category_id'] ?? null,
                    'chemical_name' => $validated['chemical_name'],
                    'synonyms' => $validated['synonyms'] ?? null,
                    'chemical_formula' => $validated['chemical_formula'],
                    'molecular_weight' => $validated['molecular_weight'] ?? null,
                    'cas_number' => $validated['cas_number'],
                    'un_number' => $validated['un_number'] ?? null,
                    'signal_word' => $validated['signal_word'],
                    'ghs_pictograms' => array_values($validated['ghs_pictograms']),
                    'hazard_statements' => $validated['hazard_statements'],
                    'composition' => $validated['composition'],
                    'physical_properties' => $validated['physical_properties'],
                    'first_aid_measures' => $validated['first_aid_measures'],
                    'required_ppe' => $validated['required_ppe'],
                    'storage_incompatibility' => $validated['storage_incompatibility'],
                    'neutralizer_agent' => $validated['neutralizer_agent'] ?? null,
                    'file_path' => $filePath,
                    'is_featured' => $isFeatured,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                ]);

                $this->auditLogService->record(
                    action: 'msds_document.created',
                    auditable: $created,
                    oldValues: null,
                    newValues: Arr::only($created->toArray(), [
                        'waste_category_id',
                        'chemical_name',
                        'cas_number',
                        'un_number',
                        'signal_word',
                        'ghs_pictograms',
                        'is_featured',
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
            ->route('msds.show', $msd)
            ->with('status', __('tps.msds.createdSuccess', ['name' => $msd->chemical_name]));
    }

    public function show(MsdsDocument $msd): View
    {
        $msd->load([
            'wasteCategory',
            'creator',
            'updater',
            'wasteInventories' => fn ($query) => $query->with('storageZone')->stored()->orderBy('max_expiry_date'),
        ]);

        return view('pages.msds.show', [
            'title' => 'MSDS — '.$msd->chemical_name,
            'msd' => $msd,
        ]);
    }

    public function edit(MsdsDocument $msd): View
    {
        return view('pages.msds.edit', [
            'title' => __('tps.msds.editTitle'),
            'msd' => $msd,
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'ghsPictograms' => MsdsDocument::GHS_PICTOGRAMS,
        ]);
    }

    public function update(StoreMsdsRequest $request, MsdsDocument $msd): RedirectResponse
    {
        $validated = $request->validated();
        $userId = (int) $request->user()->id;

        $tracked = [
            'waste_category_id',
            'chemical_name',
            'cas_number',
            'un_number',
            'signal_word',
            'ghs_pictograms',
            'neutralizer_agent',
            'is_featured',
            'file_path',
        ];
        $oldSnapshot = Arr::only($msd->toArray(), $tracked);
        $oldFilePath = $msd->file_path;

        $nextFilePath = $oldFilePath;
        $shouldDeleteOldFile = false;
        $uploadedNewFilePath = null;

        if ($request->hasFile('msds_file')) {
            $uploadedNewFilePath = $request->file('msds_file')->store('msds', 'private');
            $nextFilePath = $uploadedNewFilePath;
            $shouldDeleteOldFile = $oldFilePath !== null;
        } elseif ($request->boolean('remove_file') && $oldFilePath !== null) {
            $nextFilePath = null;
            $shouldDeleteOldFile = true;
        }

        try {
            DB::transaction(function () use ($msd, $validated, $nextFilePath, $userId, $tracked, $oldSnapshot): void {
                $isFeatured = (bool) ($validated['is_featured'] ?? false);

                if ($isFeatured) {
                    MsdsDocument::query()
                        ->whereKeyNot($msd->id)
                        ->where('is_featured', true)
                        ->update(['is_featured' => false]);
                }

                $msd->update([
                    'waste_category_id' => $validated['waste_category_id'] ?? null,
                    'chemical_name' => $validated['chemical_name'],
                    'synonyms' => $validated['synonyms'] ?? null,
                    'chemical_formula' => $validated['chemical_formula'],
                    'molecular_weight' => $validated['molecular_weight'] ?? null,
                    'cas_number' => $validated['cas_number'],
                    'un_number' => $validated['un_number'] ?? null,
                    'signal_word' => $validated['signal_word'],
                    'ghs_pictograms' => array_values($validated['ghs_pictograms']),
                    'hazard_statements' => $validated['hazard_statements'],
                    'composition' => $validated['composition'],
                    'physical_properties' => $validated['physical_properties'],
                    'first_aid_measures' => $validated['first_aid_measures'],
                    'required_ppe' => $validated['required_ppe'],
                    'storage_incompatibility' => $validated['storage_incompatibility'],
                    'neutralizer_agent' => $validated['neutralizer_agent'] ?? null,
                    'file_path' => $nextFilePath,
                    'is_featured' => $isFeatured,
                    'updated_by' => $userId,
                ]);

                $fresh = $msd->fresh();
                $newSnapshot = Arr::only($fresh->toArray(), $tracked);

                $this->auditLogService->record(
                    action: 'msds_document.updated',
                    auditable: $fresh,
                    oldValues: $oldSnapshot,
                    newValues: $newSnapshot,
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
            ->route('msds.show', $msd)
            ->with('status', __('tps.msds.updatedSuccess', ['name' => $msd->chemical_name]));
    }

    public function destroy(Request $request, MsdsDocument $msd): RedirectResponse
    {
        $name = $msd->chemical_name;
        $oldSnapshot = Arr::only($msd->toArray(), [
            'chemical_name',
            'cas_number',
            'un_number',
            'signal_word',
            'file_path',
        ]);

        $msd->delete();

        $this->auditLogService->record(
            action: 'msds_document.deleted',
            auditable: $msd,
            oldValues: $oldSnapshot,
            newValues: null,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('msds.index')
            ->with('status', __('tps.msds.deletedSuccess', ['name' => $name]));
    }

    public function pdf(MsdsDocument $msd): Response
    {
        $msd->load(['wasteCategory', 'creator']);

        $pdf = Pdf::loadView('pdf.msds-summary', [
            'msd' => $msd,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('msds-'.Str::slug($msd->chemical_name).'.pdf');
    }

    public function downloadOriginal(MsdsDocument $msd): StreamedResponse
    {
        if (! $msd->file_path || ! Storage::disk('private')->exists($msd->file_path)) {
            abort(404);
        }

        $downloadName = 'msds-asli-'.Str::slug($msd->chemical_name).'.pdf';

        return Storage::disk('private')->download($msd->file_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
