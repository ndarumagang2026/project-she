<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_SHE = 'she';

    public const ROLE_GUDANG = 'gudang';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'employee_id',
        'department',
        'role',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'department' => 'SHE-HRGA',
        'role' => self::ROLE_GUDANG,
        'is_active' => true,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isShe(): bool
    {
        return $this->role === self::ROLE_SHE;
    }

    public function isGudang(): bool
    {
        return $this->role === self::ROLE_GUDANG;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => __('tps.roles.super_admin'),
            self::ROLE_SHE => __('tps.roles.she'),
            default => __('tps.roles.gudang'),
        };
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @return HasMany<WasteInventory, $this>
     */
    public function recordedWasteInventories(): HasMany
    {
        return $this->hasMany(WasteInventory::class, 'recorded_by');
    }

    /**
     * @return HasMany<WasteTransaction, $this>
     */
    public function wasteTransactions(): HasMany
    {
        return $this->hasMany(WasteTransaction::class, 'created_by');
    }

    /**
     * @return HasMany<MsdsDocument, $this>
     */
    public function createdMsdsDocuments(): HasMany
    {
        return $this->hasMany(MsdsDocument::class, 'created_by');
    }

    /**
     * @return HasMany<SpillIncident, $this>
     */
    public function reportedSpillIncidents(): HasMany
    {
        return $this->hasMany(SpillIncident::class, 'created_by');
    }

    /**
     * @return HasMany<SpillIncident, $this>
     */
    public function resolvedSpillIncidents(): HasMany
    {
        return $this->hasMany(SpillIncident::class, 'resolved_by');
    }

    /**
     * @return HasMany<ComplianceDocument, $this>
     */
    public function complianceDocuments(): HasMany
    {
        return $this->hasMany(ComplianceDocument::class, 'uploaded_by');
    }

    /**
     * @return HasMany<AuditLog, $this>
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
