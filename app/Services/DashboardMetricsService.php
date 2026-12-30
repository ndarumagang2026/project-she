<?php

namespace App\Services;

use App\Models\ComplianceDocument;
use App\Models\MsdsDocument;
use App\Models\SpillIncident;
use App\Models\StorageZone;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DashboardMetricsService
{
    public const DEFAULT_CAPACITY_KG = 8000.0;

    public const EXPIRING_THRESHOLD_DAYS = 15;

    /**
     * @var array<int, string>
     */
    private const DAY_LABELS = [
        1 => 'Sen',
        2 => 'Sel',
        3 => 'Rab',
        4 => 'Kam',
        5 => 'Jum',
        6 => 'Sab',
        7 => 'Min',
    ];

    /**
     * @var array<int, string>
     */
    private const MONTH_LABELS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Collect all metrics, chart series, and previews for the TPS B3 dashboard.
     *
     * @return array<string, mixed>
     */
    public function getDashboardMetrics(): array
    {
        $storedAggregate = WasteInventory::query()
            ->stored()
            ->selectRaw('COALESCE(SUM(weight_kg), 0) as total_weight_kg, COUNT(*) as batch_count')
            ->first();

        $totalWeightKg = round((float) ($storedAggregate?->total_weight_kg ?? 0.0), 2);
        $storedBatchCount = (int) ($storedAggregate?->batch_count ?? 0);

        $zoneCapacityKg = (float) StorageZone::query()->sum('capacity_kg');
        $capacityKg = $zoneCapacityKg > 0 ? round($zoneCapacityKg, 2) : self::DEFAULT_CAPACITY_KG;

        $occupancyPercentage = $capacityKg > 0
            ? round(($totalWeightKg / $capacityKg) * 100, 1)
            : 0.0;
        $remainingCapacityKg = round(max(0.0, $capacityKg - $totalWeightKg), 2);
        $occupancyStatus = $this->resolveOccupancyStatus($occupancyPercentage);

        $totalCategories = WasteCategory::query()->count();
        $categoriesWithMsds = WasteCategory::query()->whereHas('msdsDocuments')->count();
        $msdsDocumentCount = MsdsDocument::query()->count();
        $msdsCompletenessPercentage = $totalCategories > 0
            ? round(($categoriesWithMsds / $totalCategories) * 100, 1)
            : 0.0;

        $expiringBatches = WasteInventory::query()
            ->with(['wasteCategory', 'storageZone'])
            ->expiringSoon(self::EXPIRING_THRESHOLD_DAYS)
            ->orderBy('max_expiry_date')
            ->orderBy('id')
            ->get();

        $mostUrgent = $expiringBatches->first();
        $overdueCount = $expiringBatches->filter(fn (WasteInventory $batch): bool => $batch->remainingDays() < 0)->count();

        $complianceStatusCounts = ComplianceDocument::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $aktifCount = (int) ($complianceStatusCounts->get(ComplianceDocument::STATUS_AKTIF) ?? 0);
        $akanBerakhirCount = (int) ($complianceStatusCounts->get(ComplianceDocument::STATUS_AKAN_BERAKHIR) ?? 0);
        $kedaluwarsaCount = (int) ($complianceStatusCounts->get(ComplianceDocument::STATUS_KEDALUWARSA) ?? 0);
        $complianceTotalCount = $aktifCount + $akanBerakhirCount + $kedaluwarsaCount;
        $complianceStatus = $this->resolveComplianceStatus($aktifCount, $akanBerakhirCount, $kedaluwarsaCount);

        $activeSpillCount = SpillIncident::query()->active()->count();

        $featuredMsds = $this->getFeaturedMsds();
        $recentInventories = WasteInventory::query()
            ->with(['wasteCategory', 'storageZone', 'msdsDocument'])
            ->stored()
            ->orderBy('max_expiry_date')
            ->orderBy('id')
            ->limit(5)
            ->get();

        $complianceSummary = $this->getComplianceSummary();
        $weeklyBalance = $this->getWeeklyBalanceData();

        return [
            'kpi' => [
                'total_weight_kg' => $totalWeightKg,
                'capacity_kg' => $capacityKg,
                'occupancy_percentage' => $occupancyPercentage,
                'remaining_capacity_kg' => $remainingCapacityKg,
                'occupancy_status' => $occupancyStatus,
                'stored_batch_count' => $storedBatchCount,
                'total_categories' => $totalCategories,
                'categories_with_msds' => $categoriesWithMsds,
                'msds_document_count' => $msdsDocumentCount,
                'msds_completeness_percentage' => $msdsCompletenessPercentage,
                'expiring_count' => $expiringBatches->count(),
                'overdue_count' => $overdueCount,
                'most_urgent_batch' => $mostUrgent !== null ? [
                    'id' => $mostUrgent->id,
                    'batch_number' => $mostUrgent->batch_number,
                    'waste_code' => $mostUrgent->wasteCategory?->waste_code ?? '-',
                    'waste_name' => $mostUrgent->wasteCategory?->name ?? '-',
                    'remaining_days' => $mostUrgent->remainingDays(),
                    'days_stored' => $mostUrgent->daysStored(),
                    'max_storage_days' => (int) ($mostUrgent->wasteCategory?->max_storage_days ?? 90),
                ] : null,
                'compliance_aktif_count' => $aktifCount,
                'compliance_akan_berakhir_count' => $akanBerakhirCount,
                'compliance_kedaluwarsa_count' => $kedaluwarsaCount,
                'compliance_total_count' => $complianceTotalCount,
                'compliance_status' => $complianceStatus,
                'active_spill_count' => $activeSpillCount,
            ],
            'weekly_balance' => $weeklyBalance,
            'occupancy_gauge' => [
                'series' => [min(100.0, $occupancyPercentage)],
                'percentage' => $occupancyPercentage,
                'used_kg' => $totalWeightKg,
                'remaining_kg' => $remainingCapacityKg,
                'capacity_kg' => $capacityKg,
                'used_tons' => round($totalWeightKg / 1000, 2),
                'remaining_tons' => round($remainingCapacityKg / 1000, 2),
                'status' => $occupancyStatus,
            ],
            'featured_msds' => $featuredMsds,
            'recent_inventories' => $recentInventories,
            'compliance_summary' => $complianceSummary,
        ];
    }

    /**
     * Search across waste inventories, MSDS documents, compliance documents, and spill incidents.
     *
     * @return array{
     *     query: string,
     *     inventories: Collection<int, WasteInventory>,
     *     msds: Collection<int, MsdsDocument>,
     *     compliance: Collection<int, ComplianceDocument>,
     *     spills: Collection<int, SpillIncident>,
     *     counts: array{inventories: int, msds: int, compliance: int, spills: int, total: int}
     * }
     */
    public function searchGlobal(string $query): array
    {
        $term = trim($query);

        if ($term === '') {
            return [
                'query' => '',
                'inventories' => collect(),
                'msds' => collect(),
                'compliance' => collect(),
                'spills' => collect(),
                'counts' => [
                    'inventories' => 0,
                    'msds' => 0,
                    'compliance' => 0,
                    'spills' => 0,
                    'total' => 0,
                ],
            ];
        }

        $operator = $this->likeOperator();
        $pattern = '%'.$this->escapeLike($term).'%';

        $inventories = WasteInventory::query()
            ->with(['wasteCategory', 'storageZone', 'msdsDocument'])
            ->where(function ($builder) use ($operator, $pattern): void {
                $builder
                    ->where('batch_number', $operator, $pattern)
                    ->orWhere('package_type', $operator, $pattern)
                    ->orWhere('manifest_number', $operator, $pattern)
                    ->orWhere('notes', $operator, $pattern)
                    ->orWhereHas('wasteCategory', function ($categoryQuery) use ($operator, $pattern): void {
                        $categoryQuery
                            ->where('waste_code', $operator, $pattern)
                            ->orWhere('name', $operator, $pattern)
                            ->orWhere('hazard_characteristic', $operator, $pattern);
                    })
                    ->orWhereHas('storageZone', function ($zoneQuery) use ($operator, $pattern): void {
                        $zoneQuery
                            ->where('code', $operator, $pattern)
                            ->orWhere('name', $operator, $pattern);
                    });
            })
            ->orderByRaw("CASE status WHEN 'stored' THEN 1 WHEN 'scheduled_pickup' THEN 2 ELSE 3 END")
            ->orderBy('max_expiry_date')
            ->limit(20)
            ->get();

        $msds = MsdsDocument::query()
            ->with(['wasteCategory'])
            ->where(function ($builder) use ($operator, $pattern): void {
                $builder
                    ->where('chemical_name', $operator, $pattern)
                    ->orWhere('synonyms', $operator, $pattern)
                    ->orWhere('chemical_formula', $operator, $pattern)
                    ->orWhere('cas_number', $operator, $pattern)
                    ->orWhere('un_number', $operator, $pattern)
                    ->orWhere('neutralizer_agent', $operator, $pattern)
                    ->orWhereHas('wasteCategory', function ($categoryQuery) use ($operator, $pattern): void {
                        $categoryQuery
                            ->where('waste_code', $operator, $pattern)
                            ->orWhere('name', $operator, $pattern);
                    });
            })
            ->orderByDesc('is_featured')
            ->orderBy('chemical_name')
            ->limit(20)
            ->get();

        $compliance = ComplianceDocument::query()
            ->where(function ($builder) use ($operator, $pattern): void {
                $builder
                    ->where('doc_code', $operator, $pattern)
                    ->orWhere('title', $operator, $pattern)
                    ->orWhere('registration_number', $operator, $pattern)
                    ->orWhere('issuer', $operator, $pattern)
                    ->orWhere('summary', $operator, $pattern);
            })
            ->orderByRaw("CASE status WHEN 'kedaluwarsa' THEN 1 WHEN 'akan_berakhir' THEN 2 ELSE 3 END")
            ->orderBy('title')
            ->limit(20)
            ->get();

        $spills = SpillIncident::query()
            ->with(['wasteCategory', 'storageZone'])
            ->where(function ($builder) use ($operator, $pattern): void {
                $builder
                    ->where('incident_code', $operator, $pattern)
                    ->orWhere('chemical_name', $operator, $pattern)
                    ->orWhere('location_detail', $operator, $pattern)
                    ->orWhere('reporter_name', $operator, $pattern)
                    ->orWhere('chronology', $operator, $pattern)
                    ->orWhereHas('wasteCategory', function ($categoryQuery) use ($operator, $pattern): void {
                        $categoryQuery
                            ->where('waste_code', $operator, $pattern)
                            ->orWhere('name', $operator, $pattern);
                    })
                    ->orWhereHas('storageZone', function ($zoneQuery) use ($operator, $pattern): void {
                        $zoneQuery
                            ->where('code', $operator, $pattern)
                            ->orWhere('name', $operator, $pattern);
                    });
            })
            ->latest('reported_at')
            ->limit(20)
            ->get();

        $counts = [
            'inventories' => $inventories->count(),
            'msds' => $msds->count(),
            'compliance' => $compliance->count(),
            'spills' => $spills->count(),
        ];
        $counts['total'] = array_sum($counts);

        return [
            'query' => $term,
            'inventories' => $inventories,
            'msds' => $msds,
            'compliance' => $compliance,
            'spills' => $spills,
            'counts' => $counts,
        ];
    }

    /**
     * Build 7-day incoming waste weight series for ApexCharts bar chart.
     *
     * @return array{categories: list<string>, dates: list<string>, data: list<float>, total_kg: float, period_label: string}
     */
    private function getWeeklyBalanceData(): array
    {
        $endDate = now()->startOfDay();
        $startDate = $endDate->copy()->subDays(6);

        $transactions = WasteTransaction::query()
            ->where('transaction_type', WasteTransaction::TYPE_IN)
            ->whereDate('transaction_date', '>=', $startDate->toDateString())
            ->whereDate('transaction_date', '<=', $endDate->toDateString())
            ->get(['transaction_date', 'weight_kg']);

        $dailyTotals = [];
        foreach ($transactions as $transaction) {
            $dateKey = $transaction->transaction_date->toDateString();
            $dailyTotals[$dateKey] = ($dailyTotals[$dateKey] ?? 0.0) + (float) $transaction->weight_kg;
        }

        $categories = [];
        $dates = [];
        $data = [];
        $totalKg = 0.0;

        for ($offset = 0; $offset < 7; $offset++) {
            $current = $startDate->copy()->addDays($offset);
            $dateKey = $current->toDateString();
            $weight = round($dailyTotals[$dateKey] ?? 0.0, 2);

            $categories[] = self::DAY_LABELS[$current->dayOfWeekIso] ?? $current->format('D');
            $dates[] = $current->day.' '.(self::MONTH_LABELS[$current->month] ?? $current->format('M'));
            $data[] = $weight;
            $totalKg += $weight;
        }

        $periodLabel = (self::MONTH_LABELS[$endDate->month] ?? $endDate->format('M')).' '.$endDate->year;

        return [
            'categories' => $categories,
            'dates' => $dates,
            'data' => $data,
            'total_kg' => round($totalKg, 2),
            'period_label' => $periodLabel,
        ];
    }

    private function getFeaturedMsds(): ?MsdsDocument
    {
        $relations = [
            'wasteCategory',
            'wasteInventories' => fn ($query) => $query->stored()->with('storageZone')->orderBy('max_expiry_date')->limit(1),
        ];

        return MsdsDocument::query()
            ->with($relations)
            ->featured()
            ->latest('updated_at')
            ->first()
            ?? MsdsDocument::query()
                ->with($relations)
                ->latest('updated_at')
                ->first();
    }

    /**
     * Surface a balanced preview (up to 4 items) prioritizing expiring/expired documents,
     * followed by both perizinan and ISO groups.
     *
     * @return Collection<int, ComplianceDocument>
     */
    private function getComplianceSummary(): Collection
    {
        $candidates = ComplianceDocument::query()
            ->orderByRaw("CASE status WHEN 'kedaluwarsa' THEN 1 WHEN 'akan_berakhir' THEN 2 ELSE 3 END")
            ->orderBy('id')
            ->limit(12)
            ->get();

        $perizinan = $candidates->where('doc_group', ComplianceDocument::GROUP_PERIZINAN)->take(2);
        $iso = $candidates->where('doc_group', ComplianceDocument::GROUP_ISO)->take(2);
        $selected = $perizinan->concat($iso);

        if ($selected->count() < 4) {
            $selectedIds = $selected->pluck('id')->all();
            $remaining = $candidates
                ->reject(fn (ComplianceDocument $doc): bool => in_array($doc->id, $selectedIds, true))
                ->take(4 - $selected->count());
            $selected = $selected->concat($remaining);
        }

        return $selected->values();
    }

    private function resolveOccupancyStatus(float $percentage): string
    {
        if ($percentage >= 90.0) {
            return 'penuh';
        }

        if ($percentage >= 75.0) {
            return 'waspada';
        }

        return 'aman';
    }

    private function resolveComplianceStatus(int $aktif, int $akanBerakhir, int $kedaluwarsa): string
    {
        if ($kedaluwarsa > 0) {
            return ComplianceDocument::STATUS_KEDALUWARSA;
        }

        if ($akanBerakhir > 0) {
            return ComplianceDocument::STATUS_AKAN_BERAKHIR;
        }

        if ($aktif > 0) {
            return ComplianceDocument::STATUS_AKTIF;
        }

        return 'belum_ada';
    }

    private function likeOperator(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
