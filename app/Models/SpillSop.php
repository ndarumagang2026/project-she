<?php

namespace App\Models;

use Database\Factories\SpillSopFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpillSop extends Model
{
    /** @use HasFactory<SpillSopFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'step_number',
        'title',
        'description',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'step_number' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @param  Builder<SpillSop>  $query
     * @return Builder<SpillSop>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<SpillSop>  $query
     * @return Builder<SpillSop>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('step_number');
    }
}
