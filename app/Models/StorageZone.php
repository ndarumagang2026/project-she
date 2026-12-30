<?php

namespace App\Models;

use Database\Factories\StorageZoneFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StorageZone extends Model
{
    /** @use HasFactory<StorageZoneFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'hazard_category',
        'capacity_kg',
        'safety_facilities',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity_kg' => 'decimal:2',
        ];
    }

    /**
     * @return HasMany<WasteInventory, $this>
     */
    public function wasteInventories(): HasMany
    {
        return $this->hasMany(WasteInventory::class);
    }

    /**
     * @return HasMany<SpillIncident, $this>
     */
    public function spillIncidents(): HasMany
    {
        return $this->hasMany(SpillIncident::class);
    }
}
