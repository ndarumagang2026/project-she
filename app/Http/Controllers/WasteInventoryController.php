<?php

namespace App\Http\Controllers;

use App\Http\Requests\DisposeWasteRequest;
use App\Http\Requests\StoreWasteInventoryRequest;
use App\Models\MsdsDocument;
use App\Models\StorageZone;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Services\WasteInventoryService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class WasteInventoryController extends Controller
{
    public function __construct(
        private readonly WasteInventoryService $inventoryService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $hazard = $request->string('hazard')->toString();
        $zoneId = $request->integer('zone');
        $status = $request->string('status')->toString();
        $perPage = in_array($request->integer('per_page'), [10, 25, 50], true) ? $request->integer('per_page') : 10;
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['batch_number', 'weight_kg', 'entry_date', 'max_expiry_date', 'status'];
        $activeSort = in_array($sort, $allowedSorts, true) ? $sort : '';

        $allowedHazards = WasteCategory::HAZARD_CHARACTERISTICS;
        $activeHazard = in_array($hazard, $allowedHazards, true) ? $hazard : '';

        $allowedStatuses = [
            WasteInventory::STATUS_STORED,
            WasteInventory::STATUS_SCHEDULED_PICKUP,
            WasteInventory::STATUS_DISPOSED,
        ];
        $activeStatus = in_array($status, $allowedStatuses, true) ? $status : '';

        $inventories = WasteInventory::query()
            ->with([
                'wasteCategory.msdsDocuments' => fn ($query) => $query->select(['id', 'waste_category_id', 'chemical_name']),
                'storageZone',
                'msdsDocument',
                'recorder',
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $subQuery) use ($like): void {
                    $subQuery
                        ->where('batch_number', 'like', $like)
                        ->orWhere('manifest_number', 'like', $like)
                        ->orWhere('package_type', 'like', $like)
                        ->orWhere('notes', 'like', $like)
                        ->orWhereHas('wasteCategory', function (Builder $catQuery) use ($like): void {
                            $catQuery
                                ->where('waste_code', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        })
                        ->orWhereHas('storageZone', function (Builder $zoneQuery) use ($like): void {
                            $zoneQuery
                                ->where('code', 'like', $like)
                                ->orWhere('name', 'like', $like);
                        });
                });
            })
            ->when($activeHazard !== '', function (Builder $query) use ($activeHazard): void {
                $query->whereHas('wasteCategory', fn (Builder $catQuery): Builder => $catQuery->where('hazard_characteristic', $activeHazard));
            })
            ->when($zoneId > 0, fn (Builder $query): Builder => $query->where('storage_zone_id', $zoneId))
            ->when($activeStatus !== '', fn (Builder $query): Builder => $query->where('status', $activeStatus))
            ->when(
                $activeSort !== '',
                fn (Builder $query): Builder => $query->orderBy($activeSort, $direction)->orderByDesc('id'),
                fn (Builder $query): Builder => $query
                    ->orderByRaw("CASE status WHEN 'stored' THEN 0 WHEN 'scheduled_pickup' THEN 1 ELSE 2 END")
                    ->orderBy('max_expiry_date')
                    ->orderByDesc('id'),
            )
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'stored_weight_kg' => round((float) WasteInventory::query()->stored()->sum('weight_kg'), 2),
            'stored_batches' => WasteInventory::query()->stored()->count(),
            'expiring_soon' => WasteInventory::query()->expiringSoon(15)->count(),
            'disposed_batches' => WasteInventory::query()->where('status', WasteInventory::STATUS_DISPOSED)->count(),
        ];

        $categories = WasteCategory::query()->orderBy('waste_code')->get();
        $zones = StorageZone::query()->orderBy('code')->get();
        $msdsDocuments = MsdsDocument::query()
            ->select(['id', 'waste_category_id', 'chemical_name', 'cas_number'])
            ->orderBy('chemical_name')
            ->get();

        return view('pages.inventories.index', [
            'title' => __('tps.inventories.title'),
            'inventories' => $inventories,
            'summary' => $summary,
            'categories' => $categories,
            'zones' => $zones,
            'msdsDocuments' => $msdsDocuments,
            'hazards' => $allowedHazards,
            'filters' => [
                'search' => $search,
                'hazard' => $activeHazard,
                'zone' => $zoneId > 0 ? $zoneId : null,
                'status' => $activeStatus,
                'per_page' => $perPage,
                'sort' => $activeSort,
                'direction' => $direction,
            ],
        ]);
    }

    public function create(): View
    {
        return view('pages.inventories.create', [
            'title' => __('tps.inventories.createTitle'),
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'zones' => StorageZone::query()->orderBy('code')->get(),
            'msdsDocuments' => MsdsDocument::query()
                ->select(['id', 'waste_category_id', 'chemical_name', 'cas_number'])
                ->orderBy('chemical_name')
                ->get(),
        ]);
    }

    public function store(StoreWasteInventoryRequest $request): RedirectResponse
    {
        $inventory = $this->inventoryService->recordIncoming(
            data: $request->validated(),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('inventories.index')
            ->with('status', __('tps.inventories.createdSuccess', [
                'batch' => $inventory->batch_number,
                'expiry' => $inventory->max_expiry_date->format('d/m/Y'),
            ]));
    }

    public function show(WasteInventory $inventory): View
    {
        $inventory->load([
            'wasteCategory.msdsDocuments',
            'storageZone',
            'msdsDocument',
            'recorder',
            'transactions' => fn ($query) => $query->with('creator')->orderByDesc('transaction_date')->orderByDesc('id'),
        ]);

        return view('pages.inventories.show', [
            'title' => __('tps.inventories.detailTitle').' — '.$inventory->batch_number,
            'inventory' => $inventory,
        ]);
    }

    public function edit(WasteInventory $inventory): View|RedirectResponse
    {
        if ($inventory->status === WasteInventory::STATUS_DISPOSED) {
            return redirect()
                ->route('inventories.show', $inventory)
                ->withErrors(['status' => __('tps.inventories.cannotEditDisposed')]);
        }

        return view('pages.inventories.edit', [
            'title' => __('tps.inventories.editTitle'),
            'inventory' => $inventory,
            'categories' => WasteCategory::query()->orderBy('waste_code')->get(),
            'zones' => StorageZone::query()->orderBy('code')->get(),
            'msdsDocuments' => MsdsDocument::query()
                ->select(['id', 'waste_category_id', 'chemical_name', 'cas_number'])
                ->orderBy('chemical_name')
                ->get(),
        ]);
    }

    public function update(StoreWasteInventoryRequest $request, WasteInventory $inventory): RedirectResponse
    {
        $updated = $this->inventoryService->updateInventory(
            inventory: $inventory,
            data: $request->validated(),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('inventories.show', $updated)
            ->with('status', __('tps.inventories.updatedSuccess', ['batch' => $updated->batch_number]));
    }

    public function destroy(Request $request, WasteInventory $inventory): RedirectResponse
    {
        $batchNumber = $inventory->batch_number;

        $this->inventoryService->deleteInventory(
            inventory: $inventory,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('inventories.index')
            ->with('status', __('tps.inventories.deletedSuccess', ['batch' => $batchNumber]));
    }

    public function dispose(DisposeWasteRequest $request, WasteInventory $inventory): RedirectResponse
    {
        $disposed = $this->inventoryService->disposeBatch(
            inventory: $inventory,
            data: $request->validated(),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('inventories.index')
            ->with('status', __('tps.inventories.disposedSuccess', [
                'batch' => $disposed->batch_number,
                'manifest' => $disposed->manifest_number,
            ]));
    }

    public function labelPdf(WasteInventory $inventory): Response
    {
        $inventory->load(['wasteCategory', 'storageZone', 'msdsDocument', 'recorder']);

        $pdf = Pdf::loadView('pdf.waste-label', [
            'inventory' => $inventory,
        ])->setPaper('a5', 'landscape');

        return $pdf->stream('label-b3-'.$inventory->batch_number.'.pdf');
    }
}
