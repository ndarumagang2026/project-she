<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditLogService
{
    /**
     * Sensitive attributes stripped before persisting audit diffs.
     *
     * @var list<string>
     */
    private const EXCLUDED_ATTRIBUTES = [
        'password',
        'remember_token',
    ];

    /**
     * Record an audit log entry for ISO 14001 / ISO 45001 traceability.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function record(
        string $action,
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null,
        ?string $ipAddress = null,
    ): ?AuditLog {
        $resolvedUserId = $userId ?? auth()->id();

        if ($resolvedUserId === null) {
            return null;
        }

        return AuditLog::query()->create([
            'user_id' => $resolvedUserId,
            'action' => $action,
            'auditable_type' => $auditable?->getMorphClass(),
            'auditable_id' => $auditable?->getKey(),
            'old_values' => $this->sanitize($oldValues),
            'new_values' => $this->sanitize($newValues),
            'ip_address' => $ipAddress ?? request()?->ip(),
            'created_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    private function sanitize(?array $values): ?array
    {
        if ($values === null || $values === []) {
            return null;
        }

        return Arr::except($values, self::EXCLUDED_ATTRIBUTES);
    }
}
