<?php

namespace App\Models;

use Database\Factories\WasteCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteCategory extends Model
{
    /** @use HasFactory<WasteCategoryFactory> */
    use HasFactory;

    /**
     * Standard B3 hazard characteristics per PP No. 22/2021.
     *
     * @var list<string>
     */
    public const HAZARD_CHARACTERISTICS = [
        'Korosif',
        'Mudah Terbakar',
        'Beracun',
        'Reaktif',
        'Infeksius',
        'Berbahaya Lingkungan',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'waste_code',
        'name',
        'hazard_characteristic',
        'max_storage_days',
        'default_packaging',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_storage_days' => 'integer',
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
     * @return HasMany<MsdsDocument, $this>
     */
    public function msdsDocuments(): HasMany
    {
        return $this->hasMany(MsdsDocument::class);
    }

    /**
     * @return HasMany<SpillIncident, $this>
     */
    public function spillIncidents(): HasMany
    {
        return $this->hasMany(SpillIncident::class);
    }
}
