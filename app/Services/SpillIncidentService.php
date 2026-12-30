<?php

namespace App\Services;

use App\Models\SpillIncident;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class SpillIncidentService
{
    public const DLH_VOLUME_THRESHOLD_LITERS = 20.0;

    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    /**
     * Evaluate K3 rule: spills > 20 Liters or severity "darurat_tinggi" require DLH reporting within 1x24h.
     */
    public function requiresDlhReport(float $estimatedVolumeLiters, string $severity): bool
    {
        return $estimatedVolumeLiters > self::DLH_VOLUME_THRESHOLD_LITERS
            || $severity === SpillIncident::SEVERITY_DARURAT_TINGGI;
    }

    /**
     * Report a new hazardous material spill incident with automatic incident code and DLH rule evaluation.
     *
     * @param  array<string, mixed>  $data
     */
    public function reportIncident(array $data, int $userId, ?UploadedFile $evidencePhoto = null): SpillIncident
    {
        $storedPhotoPath = null;
        if ($evidencePhoto !== null) {
            $storedPhotoPath = $evidencePhoto->store('spills', 'private');
        }

        try {
            return DB::transaction(function () use ($data, $userId, $storedPhotoPath): SpillIncident {
                $now = now();
                $volumeLiters = round((float) $data['estimated_volume_liters'], 2);
                $severity = (string) $data['severity'];
                $requiresDlh = $this->requiresDlhReport($volumeLiters, $severity);

                $volumeLabel = isset($data['volume_label']) && trim((string) $data['volume_label']) !== ''
                    ? trim((string) $data['volume_label'])
                    : $this->formatVolumeLabel($volumeLiters);

                $initialStatus = isset($data['status']) && in_array($data['status'], [
                    SpillIncident::STATUS_DILAPORKAN,
                    SpillIncident::STATUS_DALAM_PENANGANAN,
                ], true)
                    ? (string) $data['status']
                    : SpillIncident::STATUS_DALAM_PENANGANAN;

                $incident = SpillIncident::query()->create([
                    'incident_code' => $this->generateIncidentCode($now),
                    'waste_category_id' => isset($data['waste_category_id']) && $data['waste_category_id'] !== ''
                        ? (int) $data['waste_category_id']
                        : null,
                    'chemical_name' => (string) $data['chemical_name'],
                    'storage_zone_id' => isset($data['storage_zone_id']) && $data['storage_zone_id'] !== ''
                        ? (int) $data['storage_zone_id']
                        : null,
                    'location_detail' => (string) $data['location_detail'],
                    'estimated_volume_liters' => $volumeLiters,
                    'volume_label' => $volumeLabel,
                    'severity' => $severity,
                    'requires_dlh_report' => $requiresDlh,
                    'reporter_name' => (string) $data['reporter_name'],
                    'chronology' => (string) $data['chronology'],
                    'corrective_action' => null,
                    'evidence_photo_path' => $storedPhotoPath,
                    'status' => $initialStatus,
                    'reported_at' => $now,
                    'resolved_at' => null,
                    'resolved_by' => null,
                    'created_by' => $userId,
                ]);

                $this->auditLogService->record(
                    action: 'spill_incident.created',
                    auditable: $incident,
                    oldValues: null,
                    newValues: Arr::only($incident->toArray(), [
                        'incident_code',
                        'waste_category_id',
                        'chemical_name',
                        'storage_zone_id',
                        'location_detail',
                        'estimated_volume_liters',
                        'severity',
                        'requires_dlh_report',
                        'status',
                        'evidence_photo_path',
                    ]),
                    userId: $userId,
                );

                return $incident->load(['wasteCategory', 'storageZone', 'creator']);
            });
        } catch (Throwable $exception) {
            if ($storedPhotoPath !== null) {
                Storage::disk('private')->delete($storedPhotoPath);
            }

            throw $exception;
        }
    }

    /**
     * Move a reported spill incident into active handling ("dalam_penanganan").
     */
    public function markInProgress(SpillIncident $incident, int $userId): SpillIncident
    {
        return DB::transaction(function () use ($incident, $userId): SpillIncident {
            $locked = SpillIncident::query()->lockForUpdate()->findOrFail($incident->id);

            if ($locked->status === SpillIncident::STATUS_SELESAI) {
                throw ValidationException::withMessages([
                    'status' => __('tps.spills.alreadyResolved'),
                ]);
            }

            if ($locked->status === SpillIncident::STATUS_DALAM_PENANGANAN) {
                return $locked->load(['wasteCategory', 'storageZone', 'creator', 'resolver']);
            }

            $oldStatus = $locked->status;

            $locked->update([
                'status' => SpillIncident::STATUS_DALAM_PENANGANAN,
            ]);

            $fresh = $locked->fresh();

            $this->auditLogService->record(
                action: 'spill_incident.handling_started',
                auditable: $fresh,
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => $fresh->status],
                userId: $userId,
            );

            return $fresh->load(['wasteCategory', 'storageZone', 'creator', 'resolver']);
        });
    }

    /**
     * Resolve and close a spill incident with mandatory corrective/decontamination action.
     *
     * @param  array<string, mixed>  $data
     */
    public function resolveIncident(SpillIncident $incident, array $data, int $userId): SpillIncident
    {
        return DB::transaction(function () use ($incident, $data, $userId): SpillIncident {
            $locked = SpillIncident::query()->lockForUpdate()->findOrFail($incident->id);

            if ($locked->status === SpillIncident::STATUS_SELESAI) {
                throw ValidationException::withMessages([
                    'status' => __('tps.spills.alreadyResolved'),
                ]);
            }

            $oldValues = [
                'status' => $locked->status,
                'corrective_action' => $locked->corrective_action,
                'resolved_at' => $locked->resolved_at?->toISOString(),
                'resolved_by' => $locked->resolved_by,
            ];

            $locked->update([
                'status' => SpillIncident::STATUS_SELESAI,
                'corrective_action' => (string) $data['corrective_action'],
                'resolved_at' => now(),
                'resolved_by' => $userId,
            ]);

            $fresh = $locked->fresh();

            $this->auditLogService->record(
                action: 'spill_incident.resolved',
                auditable: $fresh,
                oldValues: $oldValues,
                newValues: [
                    'status' => $fresh->status,
                    'corrective_action' => $fresh->corrective_action,
                    'resolved_at' => $fresh->resolved_at?->toISOString(),
                    'resolved_by' => $fresh->resolved_by,
                ],
                userId: $userId,
            );

            return $fresh->load(['wasteCategory', 'storageZone', 'creator', 'resolver']);
        });
    }

    /**
     * Delete a spill incident record and remove its private evidence photo if present.
     */
    public function deleteIncident(SpillIncident $incident, int $userId): void
    {
        $photoPath = $incident->evidence_photo_path;

        DB::transaction(function () use ($incident, $userId): void {
            $oldValues = Arr::only($incident->toArray(), [
                'incident_code',
                'chemical_name',
                'location_detail',
                'estimated_volume_liters',
                'severity',
                'requires_dlh_report',
                'status',
            ]);

            $incident->delete();

            $this->auditLogService->record(
                action: 'spill_incident.deleted',
                auditable: $incident,
                oldValues: $oldValues,
                newValues: null,
                userId: $userId,
            );
        });

        if ($photoPath !== null) {
            Storage::disk('private')->delete($photoPath);
        }
    }

    /**
     * Generate sequential unique incident code in format SPL-YYYY-NNN.
     */
    private function generateIncidentCode(Carbon $reportedAt): string
    {
        $prefix = 'SPL-'.$reportedAt->format('Y').'-';

        $latestCode = SpillIncident::query()
            ->where('incident_code', 'like', $prefix.'%')
            ->orderByDesc('incident_code')
            ->lockForUpdate()
            ->value('incident_code');

        $nextNumber = 1;
        if (is_string($latestCode) && str_starts_with($latestCode, $prefix)) {
            $suffix = substr($latestCode, strlen($prefix));
            if (ctype_digit($suffix)) {
                $nextNumber = (int) $suffix + 1;
            }
        }

        return $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    private function formatVolumeLabel(float $volumeLiters): string
    {
        $isWhole = abs($volumeLiters - round($volumeLiters)) < 0.001;
        $formatted = number_format($volumeLiters, $isWhole ? 0 : 2, ',', '.');

        return '± '.$formatted.' Liter';
    }
}
