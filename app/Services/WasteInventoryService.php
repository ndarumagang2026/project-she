<?php

namespace App\Services;

use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WasteInventoryService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    /**
     * Record an incoming hazardous waste batch, auto-calculating batch number and max expiry date.
     *
     * @param  array<string, mixed>  $data
     */
    public function recordIncoming(array $data, int $userId): WasteInventory
    {
        return DB::transaction(function () use ($data, $userId): WasteInventory {
            $category = WasteCategory::query()->findOrFail((int) $data['waste_category_id']);
            $entryDate = Carbon::parse((string) $data['entry_date'])->startOfDay();
            $maxExpiryDate = $entryDate->copy()->addDays($category->max_storage_days);
            $batchNumber = $this->generateBatchNumber($entryDate);

            $inventory = WasteInventory::query()->create([
                'batch_number' => $batchNumber,
                'waste_category_id' => $category->id,
                'storage_zone_id' => (int) $data['storage_zone_id'],
                'msds_document_id' => isset($data['msds_document_id']) && $data['msds_document_id'] !== ''
                    ? (int) $data['msds_document_id']
                    : null,
                'weight_kg' => round((float) $data['weight_kg'], 2),
                'package_count' => (int) $data['package_count'],
                'package_type' => (string) $data['package_type'],
                'entry_date' => $entryDate->toDateString(),
                'max_expiry_date' => $maxExpiryDate->toDateString(),
                'status' => WasteInventory::STATUS_STORED,
                'manifest_number' => null,
                'disposed_at' => null,
                'notes' => $data['notes'] ?? null,
                'recorded_by' => $userId,
            ]);

            WasteTransaction::query()->create([
                'waste_inventory_id' => $inventory->id,
                'transaction_type' => WasteTransaction::TYPE_IN,
                'weight_kg' => $inventory->weight_kg,
                'transaction_date' => $entryDate->toDateString(),
                'festronik_manifest_no' => null,
                'transporter_name' => null,
                'notes' => $data['notes'] ?? ('Penerimaan batch '.$batchNumber),
                'created_by' => $userId,
            ]);

            $this->auditLogService->record(
                action: 'waste_inventory.created',
                auditable: $inventory,
                oldValues: null,
                newValues: Arr::only($inventory->toArray(), [
                    'batch_number',
                    'waste_category_id',
                    'storage_zone_id',
                    'msds_document_id',
                    'weight_kg',
                    'package_count',
                    'package_type',
                    'entry_date',
                    'max_expiry_date',
                    'status',
                ]),
                userId: $userId,
            );

            return $inventory->load(['wasteCategory', 'storageZone', 'msdsDocument']);
        });
    }

    /**
     * Update an existing stored/scheduled hazardous waste inventory batch.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateInventory(WasteInventory $inventory, array $data, int $userId): WasteInventory
    {
        return DB::transaction(function () use ($inventory, $data, $userId): WasteInventory {
            $locked = WasteInventory::query()->lockForUpdate()->findOrFail($inventory->id);

            if ($locked->status === WasteInventory::STATUS_DISPOSED) {
                throw ValidationException::withMessages([
                    'status' => __('tps.inventories.cannotEditDisposed'),
                ]);
            }

            $tracked = [
                'waste_category_id',
                'storage_zone_id',
                'msds_document_id',
                'weight_kg',
                'package_count',
                'package_type',
                'entry_date',
                'max_expiry_date',
                'status',
                'notes',
            ];
            $oldSnapshot = Arr::only($locked->toArray(), $tracked);

            $category = WasteCategory::query()->findOrFail((int) $data['waste_category_id']);
            $entryDate = Carbon::parse((string) $data['entry_date'])->startOfDay();
            $maxExpiryDate = $entryDate->copy()->addDays($category->max_storage_days);

            $allowedStatuses = [
                WasteInventory::STATUS_STORED,
                WasteInventory::STATUS_SCHEDULED_PICKUP,
            ];
            $nextStatus = isset($data['status']) && in_array($data['status'], $allowedStatuses, true)
                ? (string) $data['status']
                : $locked->status;

            $locked->update([
                'waste_category_id' => $category->id,
                'storage_zone_id' => (int) $data['storage_zone_id'],
                'msds_document_id' => isset($data['msds_document_id']) && $data['msds_document_id'] !== ''
                    ? (int) $data['msds_document_id']
                    : null,
                'weight_kg' => round((float) $data['weight_kg'], 2),
                'package_count' => (int) $data['package_count'],
                'package_type' => (string) $data['package_type'],
                'entry_date' => $entryDate->toDateString(),
                'max_expiry_date' => $maxExpiryDate->toDateString(),
                'status' => $nextStatus,
                'notes' => $data['notes'] ?? null,
            ]);

            $fresh = $locked->fresh();
            $newSnapshot = Arr::only($fresh->toArray(), $tracked);

            $changedKeys = [];
            foreach ($tracked as $key) {
                if (($oldSnapshot[$key] ?? null) !== ($newSnapshot[$key] ?? null)) {
                    $changedKeys[] = $key;
                }
            }

            if ($changedKeys !== []) {
                $this->auditLogService->record(
                    action: 'waste_inventory.updated',
                    auditable: $fresh,
                    oldValues: Arr::only($oldSnapshot, $changedKeys),
                    newValues: Arr::only($newSnapshot, $changedKeys),
                    userId: $userId,
                );
            }

            return $fresh->load(['wasteCategory', 'storageZone', 'msdsDocument']);
        });
    }

    /**
     * Record disposal / third-party pickup with Festronik KLHK manifest number.
     *
     * @param  array<string, mixed>  $data
     */
    public function disposeBatch(WasteInventory $inventory, array $data, int $userId): WasteInventory
    {
        return DB::transaction(function () use ($inventory, $data, $userId): WasteInventory {
            $locked = WasteInventory::query()->lockForUpdate()->findOrFail($inventory->id);

            if ($locked->status === WasteInventory::STATUS_DISPOSED) {
                throw ValidationException::withMessages([
                    'status' => __('tps.inventories.alreadyDisposed'),
                ]);
            }

            $oldValues = [
                'status' => $locked->status,
                'manifest_number' => $locked->manifest_number,
                'disposed_at' => $locked->disposed_at?->toISOString(),
            ];

            $transactionDate = Carbon::parse((string) $data['transaction_date'])->startOfDay();
            $disposedAt = $transactionDate->isToday() ? now() : $transactionDate->copy()->setTime(12, 0);

            $locked->update([
                'status' => WasteInventory::STATUS_DISPOSED,
                'manifest_number' => (string) $data['festronik_manifest_no'],
                'disposed_at' => $disposedAt,
            ]);

            WasteTransaction::query()->create([
                'waste_inventory_id' => $locked->id,
                'transaction_type' => WasteTransaction::TYPE_OUT,
                'weight_kg' => $locked->weight_kg,
                'transaction_date' => $transactionDate->toDateString(),
                'festronik_manifest_no' => (string) $data['festronik_manifest_no'],
                'transporter_name' => (string) $data['transporter_name'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $userId,
            ]);

            $fresh = $locked->fresh();

            $this->auditLogService->record(
                action: 'waste_inventory.disposed',
                auditable: $fresh,
                oldValues: $oldValues,
                newValues: [
                    'status' => $fresh->status,
                    'manifest_number' => $fresh->manifest_number,
                    'disposed_at' => $fresh->disposed_at?->toISOString(),
                    'transporter_name' => (string) $data['transporter_name'],
                    'transaction_date' => $transactionDate->toDateString(),
                ],
                userId: $userId,
            );

            return $fresh->load(['wasteCategory', 'storageZone', 'msdsDocument']);
        });
    }

    /**
     * Soft-delete an inventory record and capture audit trail.
     */
    public function deleteInventory(WasteInventory $inventory, int $userId): void
    {
        DB::transaction(function () use ($inventory, $userId): void {
            $oldValues = Arr::only($inventory->toArray(), [
                'batch_number',
                'waste_category_id',
                'storage_zone_id',
                'weight_kg',
                'status',
            ]);

            $inventory->delete();

            $this->auditLogService->record(
                action: 'waste_inventory.deleted',
                auditable: $inventory,
                oldValues: $oldValues,
                newValues: null,
                userId: $userId,
            );
        });
    }

    /**
     * Generate sequential unique batch number in format B3-YYYYMM-XXXX.
     */
    private function generateBatchNumber(Carbon $entryDate): string
    {
        $prefix = 'B3-'.$entryDate->format('Ym').'-';

        $latestBatch = WasteInventory::withTrashed()
            ->where('batch_number', 'like', $prefix.'%')
            ->orderByDesc('batch_number')
            ->lockForUpdate()
            ->value('batch_number');

        $nextNumber = 1;
        if (is_string($latestBatch) && str_starts_with($latestBatch, $prefix)) {
            $suffix = substr($latestBatch, strlen($prefix));
            if (ctype_digit($suffix)) {
                $nextNumber = (int) $suffix + 1;
            }
        }

        return $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
