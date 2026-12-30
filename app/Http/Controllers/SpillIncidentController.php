<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResolveSpillIncidentRequest;
use App\Http\Requests\StoreSpillIncidentRequest;
use App\Models\SpillIncident;
use App\Models\StorageZone;
use App\Models\WasteCategory;
use App\Services\SpillIncidentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpillIncidentController extends Controller
{
    public function __construct(
        private readonly SpillIncidentService $spillIncidentService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $status = $request->string('status')->toString();
        $severity = $request->string('severity')->toString();
        $dlhOnly = $request->boolean('dlh');

        $allowedStatuses = [
            SpillIncident::STATUS_DILAPORKAN,
            SpillIncident::STATUS_DALAM_PENANGANAN,
            SpillIncident::STATUS_SELESAI,
        ];
        $activeStatus = in_array($status, $allowedStatuses, true) ? $status : '';

        $allowedSeverities = [
            SpillIncident::SEVERITY_RINGAN,
            SpillIncident::SEVERITY_SEDANG,
            SpillIncident::SEVERITY_DARURAT_TINGGI,
        ];
        $activeSeverity = in_array($severity, $allowedSeverities, true) ? $severity : '';

        $incidents = SpillIncident::query()
            ->with(['wasteCategory', 'storageZone', 'creator', 'resolver'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $subQuery) use ($like): void {
                    $subQuery
                        ->where('incident_code', 'like', $like)
                        ->orWhere('chemical_name', 'like', $like)
                        ->orWhere('location_detail', 'like', $like)
                        ->orWhere('reporter_name', 'like', $like)
                        ->orWhere('chronology', 'like', $like);
                });
            })
            ->when($activeStatus !== '', fn (Builder $query): Builder => $query->where('status', $activeStatus))
            ->when($activeSeverity !== '', fn (Builder $query): Builder => $query->where('severity', $activeSeverity))
            ->when($dlhOnly, fn (Builder $query): Builder => $query->requiresDlh())
            ->orderByRaw("CASE status WHEN 'dilaporkan' THEN 0 WHEN 'dalam_penanganan' THEN 1 ELSE 2 END")
            ->orderByDesc('reported_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'total' => SpillIncident::query()->count(),
            'active' => SpillIncident::query()->active()->count(),
            'dlh_required' => SpillIncident::query()->requiresDlh()->count(),
            'active_dlh_required' => SpillIncident::query()->active()->requiresDlh()->count(),
            'resolved' => SpillIncident::query()->where('status', SpillIncident::STATUS_SELESAI)->count(),
        ];

        return view('pages.spills.index', [
            'title' => __('tps.spills.title'),
            'incidents' => $incidents,
            'summary' => $summary,
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'zones' => StorageZone::query()->orderBy('code')->get(),
            'filters' => [
                'search' => $search,
                'status' => $activeStatus,
                'severity' => $activeSeverity,
                'dlh' => $dlhOnly,
            ],
        ]);
    }

    public function create(): View
    {
        return view('pages.spills.create', [
            'title' => __('tps.spills.createTitle'),
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'zones' => StorageZone::query()->orderBy('code')->get(),
        ]);
    }

    public function store(StoreSpillIncidentRequest $request): RedirectResponse
    {
        $incident = $this->spillIncidentService->reportIncident(
            data: $request->validated(),
            userId: (int) $request->user()->id,
            evidencePhoto: $request->file('evidence_photo'),
        );

        $flashKey = $incident->requires_dlh_report
            ? 'tps.spills.createdDlhWarning'
            : 'tps.spills.createdSuccess';

        return redirect()
            ->route('spills.show', $incident)
            ->with('status', __($flashKey, ['code' => $incident->incident_code]));
    }

    public function show(SpillIncident $spill): View
    {
        $spill->load(['wasteCategory.msdsDocuments', 'storageZone', 'creator', 'resolver']);

        return view('pages.spills.show', [
            'title' => __('tps.spills.detailTitle').' — '.$spill->incident_code,
            'spill' => $spill,
        ]);
    }

    public function markInProgress(Request $request, SpillIncident $spill): RedirectResponse
    {
        $updated = $this->spillIncidentService->markInProgress(
            incident: $spill,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('spills.show', $updated)
            ->with('status', __('tps.spills.handlingStartedSuccess', ['code' => $updated->incident_code]));
    }

    public function resolve(ResolveSpillIncidentRequest $request, SpillIncident $spill): RedirectResponse
    {
        $resolved = $this->spillIncidentService->resolveIncident(
            incident: $spill,
            data: $request->validated(),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('spills.show', $resolved)
            ->with('status', __('tps.spills.resolvedSuccess', ['code' => $resolved->incident_code]));
    }

    public function evidence(SpillIncident $spill): StreamedResponse
    {
        if (! $spill->evidence_photo_path || ! Storage::disk('private')->exists($spill->evidence_photo_path)) {
            abort(404);
        }

        return Storage::disk('private')->response($spill->evidence_photo_path);
    }

    public function pdf(SpillIncident $spill): Response
    {
        $spill->load(['wasteCategory', 'storageZone', 'creator', 'resolver']);

        $pdf = Pdf::loadView('pdf.spill-report', [
            'spill' => $spill,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('berita-acara-tumpahan-'.$spill->incident_code.'.pdf');
    }

    public function destroy(Request $request, SpillIncident $spill): RedirectResponse
    {
        $code = $spill->incident_code;

        $this->spillIncidentService->deleteIncident(
            incident: $spill,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('spills.index')
            ->with('status', __('tps.spills.deletedSuccess', ['code' => $code]));
    }
}
