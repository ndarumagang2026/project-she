<?php

namespace App\Models;

use Database\Factories\WasteInventoryFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WasteInventory extends Model
{
    /** @use HasFactory<WasteInventoryFactory> */
    use HasFactory, SoftDeletes;

    public const STATUS_STORED = 'stored';

    public const STATUS_SCHEDULED_PICKUP = 'scheduled_pickup';

    public const STATUS_DISPOSED = 'disposed';

    /**
     * @var list<string>
     */
    protected $fillable = [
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
        'manifest_number',
        'disposed_at',
        'notes',
        'recorded_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'weight_kg' => 'decimal:2',
            'package_count' => 'integer',
            'entry_date' => 'date',
            'max_expiry_date' => 'date',
            'disposed_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<WasteInventory>  $query
     * @return Builder<WasteInventory>
     */
    public function scopeStored(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_STORED);
    }

    /**
     * @param  Builder<WasteInventory>  $query
     * @return Builder<WasteInventory>
     */
    public function scopeExpiringSoon(Builder $query, int $days = 15): Builder
    {
        return $query
            ->stored()
            ->whereDate('max_expiry_date', '<=', now()->startOfDay()->addDays($days));
    }

    public function daysStored(): int
    {
        $endDate = $this->disposed_at?->copy()->startOfDay() ?? now()->startOfDay();

        return max(0, (int) $this->entry_date->startOfDay()->diffInDays($endDate, false));
    }

    public function remainingDays(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->max_expiry_date->startOfDay(), false);
    }

    public function isExpiringSoon(int $days = 15): bool
    {
        return $this->status === self::STATUS_STORED && $this->remainingDays() <= $days;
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
     * @return BelongsTo<MsdsDocument, $this>
     */
    public function msdsDocument(): BelongsTo
    {
        return $this->belongsTo(MsdsDocument::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * @return HasMany<WasteTransaction, $this>
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class);
    }
}
