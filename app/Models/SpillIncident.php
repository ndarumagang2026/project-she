<?php

namespace App\Models;

use Database\Factories\SpillIncidentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpillIncident extends Model
{
    /** @use HasFactory<SpillIncidentFactory> */
    use HasFactory;

    public const SEVERITY_RINGAN = 'ringan';

    public const SEVERITY_SEDANG = 'sedang';

    public const SEVERITY_DARURAT_TINGGI = 'darurat_tinggi';

    public const STATUS_DILAPORKAN = 'dilaporkan';

    public const STATUS_DALAM_PENANGANAN = 'dalam_penanganan';

    public const STATUS_SELESAI = 'selesai';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'incident_code',
        'waste_category_id',
        'chemical_name',
        'storage_zone_id',
        'location_detail',
        'estimated_volume_liters',
        'volume_label',
        'severity',
        'requires_dlh_report',
        'reporter_name',
        'chronology',
        'corrective_action',
        'evidence_photo_path',
        'status',
        'reported_at',
        'resolved_at',
        'resolved_by',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'estimated_volume_liters' => 'decimal:2',
            'requires_dlh_report' => 'boolean',
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<SpillIncident>  $query
     * @return Builder<SpillIncident>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_DILAPORKAN, self::STATUS_DALAM_PENANGANAN]);
    }

    /**
     * @param  Builder<SpillIncident>  $query
     * @return Builder<SpillIncident>
     */
    public function scopeRequiresDlh(Builder $query): Builder
    {
        return $query->where('requires_dlh_report', true);
    }

    /**
     * @return BelongsTo<WasteCategory, $this>
     */
    public function wasteCategory(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class);
    }

    /**
     * @return BelongsTo<StorageZone, $this>
     */
    public function storageZone(): BelongsTo
    {
        return $this->belongsTo(StorageZone::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
