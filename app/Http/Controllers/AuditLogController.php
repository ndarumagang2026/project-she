<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ComplianceDocument;
use App\Models\EmergencyContact;
use App\Models\MsdsDocument;
use App\Models\SpillIncident;
use App\Models\SpillSop;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuditLogController extends Controller
{
    /**
     * Friendly Indonesian labels for auditable Eloquent models.
     *
     * @var array<class-string, string>
     */
    private const MODEL_LABELS = [
        WasteInventory::class => 'Stok & Inventaris B3',
        WasteTransaction::class => 'Transaksi Limbah B3',
        MsdsDocument::class => 'Dokumen MSDS (LDKB)',
        SpillIncident::class => 'Insiden Tumpahan B3',
        ComplianceDocument::class => 'Perizinan & ISO',
        EmergencyContact::class => 'Kontak Darurat',
        SpillSop::class => 'SOP Tumpahan B3',
        StorageZone::class => 'Zona Penyimpanan',
        WasteCategory::class => 'Kategori Limbah B3',
        User::class => 'Pengguna Sistem',
    ];

    /**
     * Human-readable labels for common audit actions.
     *
     * @var array<string, string>
     */
    private const ACTION_LABELS = [
        'auth.login' => 'Login Sistem',
        'auth.logout' => 'Logout Sistem',
        'profile.updated' => 'Profil Diperbarui',
        'profile.password_updated' => 'Kata Sandi Diubah',
        'user.created' => 'Pengguna Ditambahkan',
        'user.updated' => 'Pengguna Diperbarui',
        'user.status_toggled' => 'Status Pengguna Diubah',
        'user.deleted' => 'Pengguna Diarsipkan',
        'waste_inventory.created' => 'Limbah Masuk Dicatat',
        'waste_inventory.updated' => 'Batch Limbah Diperbarui',
        'waste_inventory.disposed' => 'Limbah Diangkut (Festronik)',
        'waste_inventory.deleted' => 'Batch Limbah Diarsipkan',
        'msds_document.created' => 'MSDS Ditambahkan',
        'msds_document.updated' => 'MSDS Diperbarui',
        'msds_document.deleted' => 'MSDS Diarsipkan',
        'spill_incident.created' => 'Tumpahan Dilaporkan',
        'spill_incident.handling_started' => 'Penanganan Tumpahan Dimulai',
        'spill_incident.resolved' => 'Insiden Tumpahan Selesai',
        'spill_incident.deleted' => 'Laporan Tumpahan Dihapus',
        'emergency_contact.created' => 'Kontak Darurat Ditambahkan',
        'emergency_contact.updated' => 'Kontak Darurat Diperbarui',
        'emergency_contact.deleted' => 'Kontak Darurat Dihapus',
        'spill_sop.created' => 'Langkah SOP Ditambahkan',
        'spill_sop.updated' => 'Langkah SOP Diperbarui',
        'spill_sop.deleted' => 'Langkah SOP Dihapus',
        'compliance_document.created' => 'Dokumen Izin/ISO Ditambahkan',
        'compliance_document.updated' => 'Dokumen Izin/ISO Diperbarui',
        'compliance_document.deleted' => 'Dokumen Izin/ISO Diarsipkan',
    ];

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $userId = $request->integer('user_id');
        $action = trim($request->string('action')->toString());
        $auditableType = trim($request->string('auditable_type')->toString());
        $dateFrom = $this->parseDateFilter($request->string('date_from')->toString());
        $dateTo = $this->parseDateFilter($request->string('date_to')->toString());
        $perPage = in_array($request->integer('per_page'), [15, 25, 50], true) ? $request->integer('per_page') : 15;
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['created_at', 'action', 'auditable_type', 'ip_address'];
        $activeSort = in_array($sort, $allowedSorts, true) ? $sort : '';

        $operator = $this->likeOperator();

        $auditLogs = AuditLog::query()
            ->with(['user' => fn ($query) => $query->withTrashed()])
            ->when($search !== '', function (Builder $query) use ($search, $operator): void {
                $pattern = '%'.$this->escapeLike($search).'%';
                $query->where(function (Builder $subQuery) use ($search, $operator, $pattern): void {
                    $subQuery
                        ->where('action', $operator, $pattern)
                        ->orWhere('ip_address', $operator, $pattern)
                        ->orWhere('auditable_type', $operator, $pattern)
                        ->orWhereHas('user', function (Builder $userQuery) use ($operator, $pattern): void {
                            $userQuery
                                ->withTrashed()
                                ->where('name', $operator, $pattern)
                                ->orWhere('email', $operator, $pattern)
                                ->orWhere('employee_id', $operator, $pattern);
                        });

                    if (ctype_digit($search)) {
                        $subQuery->orWhere('auditable_id', (int) $search);
                    }
                });
            })
            ->when($userId > 0, fn (Builder $query): Builder => $query->where('user_id', $userId))
            ->when($action !== '', fn (Builder $query): Builder => $query->where('action', $action))
            ->when($auditableType !== '', fn (Builder $query): Builder => $query->where('auditable_type', $auditableType))
            ->when($dateFrom !== null, fn (Builder $query): Builder => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== null, fn (Builder $query): Builder => $query->whereDate('created_at', '<=', $dateTo))
            ->when(
                $activeSort !== '',
                fn (Builder $query): Builder => $query->orderBy($activeSort, $direction)->orderByDesc('id'),
                fn (Builder $query): Builder => $query->orderByDesc('created_at')->orderByDesc('id'),
            )
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'total' => AuditLog::query()->count(),
            'today' => AuditLog::query()->where('created_at', '>=', now()->startOfDay())->count(),
            'last_7_days' => AuditLog::query()->where('created_at', '>=', now()->subDays(6)->startOfDay())->count(),
            'distinct_users' => AuditLog::query()->distinct('user_id')->count('user_id'),
        ];

        $users = User::withTrashed()
            ->orderBy('name')
            ->get(['id', 'name', 'role', 'employee_id']);

        $actions = AuditLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action')
            ->all();

        $recordedTypes = AuditLog::query()
            ->whereNotNull('auditable_type')
            ->select('auditable_type')
            ->distinct()
            ->orderBy('auditable_type')
            ->pluck('auditable_type')
            ->all();

        $auditableTypes = $this->buildAuditableTypeOptions($recordedTypes);

        $logPresentations = [];
        foreach ($auditLogs as $log) {
            $meta = $this->resolveActionMeta($log->action);
            $diffRows = $this->buildDiffRows($log->old_values, $log->new_values);
            $modelLabel = $this->resolveModelLabel($log->auditable_type);

            $logPresentations[$log->id] = [
                'id' => $log->id,
                'action' => $log->action,
                'action_label' => $meta['label'],
                'action_tone' => $meta['tone'],
                'model_label' => $modelLabel,
                'auditable_id' => $log->auditable_id,
                'user_name' => $log->user?->name ?? '-',
                'user_email' => $log->user?->email ?? '-',
                'user_role_label' => $log->user !== null ? $log->user->roleLabel() : '-',
                'ip_address' => $log->ip_address ?? '-',
                'created_at' => $log->created_at?->format('d/m/Y H:i:s') ?? '-',
                'diff_count' => count($diffRows),
                'rows' => $diffRows,
            ];
        }

        return view('pages.audit-logs.index', [
            'title' => __('tps.auditLogs.title'),
            'auditLogs' => $auditLogs,
            'logPresentations' => $logPresentations,
            'summary' => $summary,
            'users' => $users,
            'actions' => $actions,
            'actionLabels' => self::ACTION_LABELS,
            'auditableTypes' => $auditableTypes,
            'filters' => [
                'search' => $search,
                'user_id' => $userId > 0 ? $userId : null,
                'action' => $action,
                'auditable_type' => $auditableType,
                'date_from' => $dateFrom ?? '',
                'date_to' => $dateTo ?? '',
                'per_page' => $perPage,
                'sort' => $activeSort,
                'direction' => $direction,
            ],
        ]);
    }

    /**
     * Build sorted model filter options merging canonical domain models with any recorded classes.
     *
     * @param  list<string>  $recordedTypes
     * @return array<string, string>
     */
    private function buildAuditableTypeOptions(array $recordedTypes): array
    {
        $options = self::MODEL_LABELS;

        foreach ($recordedTypes as $type) {
            if (! array_key_exists($type, $options)) {
                $options[$type] = class_basename($type);
            }
        }

        asort($options);

        return $options;
    }

    private function resolveModelLabel(?string $auditableType): string
    {
        if ($auditableType === null || $auditableType === '') {
            return __('tps.auditLogs.systemEntity');
        }

        return self::MODEL_LABELS[$auditableType] ?? class_basename($auditableType);
    }

    /**
     * @return array{label: string, tone: string}
     */
    private function resolveActionMeta(string $action): array
    {
        $label = self::ACTION_LABELS[$action] ?? $action;

        $tone = match (true) {
            str_ends_with($action, '.deleted') => 'error',
            str_ends_with($action, '.created') => 'brand',
            str_ends_with($action, '.disposed'), str_ends_with($action, '.resolved') => 'blue',
            str_ends_with($action, '.updated'),
            str_ends_with($action, '.status_toggled'),
            str_ends_with($action, '.handling_started'),
            str_ends_with($action, '.password_updated') => 'warning',
            default => 'gray',
        };

        return [
            'label' => $label,
            'tone' => $tone,
        ];
    }

    /**
     * Build structured attribute-by-attribute diff rows for the modal viewer.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     * @return list<array{field: string, old: string, new: string, changed: bool}>
     */
    private function buildDiffRows(?array $oldValues, ?array $newValues): array
    {
        $old = $oldValues ?? [];
        $new = $newValues ?? [];
        $keys = array_values(array_unique(array_merge(array_keys($old), array_keys($new))));

        $rows = [];
        foreach ($keys as $key) {
            $hasOld = array_key_exists($key, $old);
            $hasNew = array_key_exists($key, $new);
            $oldFormatted = $hasOld ? $this->formatDiffValue($old[$key]) : '—';
            $newFormatted = $hasNew ? $this->formatDiffValue($new[$key]) : '—';

            $rows[] = [
                'field' => (string) $key,
                'old' => $oldFormatted,
                'new' => $newFormatted,
                'changed' => $oldFormatted !== $newFormatted,
            ];
        }

        return $rows;
    }

    private function formatDiffValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        if (is_bool($value)) {
            return $value ? __('tps.auditLogs.boolYes') : __('tps.auditLogs.boolNo');
        }

        if (is_array($value)) {
            $encoded = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            return is_string($encoded) ? $encoded : '[]';
        }

        return (string) $value;
    }

    private function parseDateFilter(string $value): ?string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        try {
            $parsed = Carbon::createFromFormat('Y-m-d', $trimmed);
            if ($parsed === false || $parsed->format('Y-m-d') !== $trimmed) {
                return null;
            }

            return $parsed->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    private function likeOperator(): string
    {
        return DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
