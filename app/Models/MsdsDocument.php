<?php

namespace App\Models;

use Database\Factories\MsdsDocumentFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MsdsDocument extends Model
{
    /** @use HasFactory<MsdsDocumentFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'waste_category_id',
        'chemical_name',
        'synonyms',
        'chemical_formula',
        'molecular_weight',
        'cas_number',
        'un_number',
        'signal_word',
        'ghs_pictograms',
        'hazard_statements',
        'composition',
        'physical_properties',
        'first_aid_measures',
        'required_ppe',
        'storage_incompatibility',
        'neutralizer_agent',
        'file_path',
        'is_featured',
        'created_by',
        'updated_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ghs_pictograms' => 'array',
            'physical_properties' => 'array',
            'first_aid_measures' => 'array',
            'required_ppe' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @param  Builder<MsdsDocument>  $query
     * @return Builder<MsdsDocument>
     */
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    /**
     * @return BelongsTo<WasteCategory, $this>
     */
    public function wasteCategory(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @return HasMany<WasteInventory, $this>
     */
    public function wasteInventories(): HasMany
    {
        return $this->hasMany(WasteInventory::class);
    }
}
