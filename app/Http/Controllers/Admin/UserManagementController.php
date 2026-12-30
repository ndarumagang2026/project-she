<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class UserManagementController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim($request->string('search')->toString());
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();
        $perPage = in_array($request->integer('per_page'), [10, 25, 50], true) ? $request->integer('per_page') : 10;
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString() === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['name', 'employee_id', 'role', 'is_active', 'created_at'];
        $activeSort = in_array($sort, $allowedSorts, true) ? $sort : '';

        $allowedRoles = [User::ROLE_SUPER_ADMIN, User::ROLE_SHE, User::ROLE_GUDANG];
        $activeRoleFilter = in_array($role, $allowedRoles, true) ? $role : '';
        $activeStatusFilter = in_array($status, ['active', 'inactive'], true) ? $status : '';

        $users = User::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $subQuery) use ($like): void {
                    $subQuery
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('employee_id', 'like', $like);
                });
            })
            ->when($activeRoleFilter !== '', fn (Builder $query): Builder => $query->where('role', $activeRoleFilter))
            ->when($activeStatusFilter === 'active', fn (Builder $query): Builder => $query->where('is_active', true))
            ->when($activeStatusFilter === 'inactive', fn (Builder $query): Builder => $query->where('is_active', false))
            ->when(
                $activeSort !== '',
                fn (Builder $query): Builder => $query->orderBy($activeSort, $direction)->orderByDesc('id'),
                fn (Builder $query): Builder => $query->orderByDesc('id'),
            )
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'total' => User::query()->count(),
            'active' => User::query()->where('is_active', true)->count(),
            'super_admin' => User::query()->where('role', User::ROLE_SUPER_ADMIN)->count(),
            'operational' => User::query()->whereIn('role', [User::ROLE_SHE, User::ROLE_GUDANG])->count(),
        ];

        return view('pages.admin.users.index', [
            'title' => __('tps.users.title'),
            'users' => $users,
            'summary' => $summary,
            'filters' => [
                'search' => $search,
                'role' => $activeRoleFilter,
                'status' => $activeStatusFilter,
                'per_page' => $perPage,
                'sort' => $activeSort,
                'direction' => $direction,
            ],
            'roles' => $this->roleOptions(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('pages.admin.users.create', [
            'title' => __('tps.users.createTitle'),
            'roles' => $this->roleOptions(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $attributes = $request->safe()->only([
            'name',
            'email',
            'employee_id',
            'department',
            'role',
            'is_active',
            'password',
        ]);

        $user = User::query()->create($attributes);

        $this->auditLogService->record(
            action: 'user.created',
            auditable: $user,
            oldValues: null,
            newValues: Arr::only($user->toArray(), [
                'name',
                'email',
                'employee_id',
                'department',
                'role',
                'is_active',
            ]),
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('tps.users.createdSuccess', ['name' => $user->name]));
    }

    public function edit(User $user): View
    {
        Gate::authorize('update', $user);

        return view('pages.admin.users.edit', [
            'title' => __('tps.users.editTitle'),
            'managedUser' => $user,
            'roles' => $this->roleOptions(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $trackedAttributes = ['name', 'email', 'employee_id', 'department', 'role', 'is_active'];
        $oldSnapshot = Arr::only($user->toArray(), $trackedAttributes);

        $payload = $request->safe()->only([
            'name',
            'email',
            'employee_id',
            'department',
            'role',
        ]);

        if ($request->has('is_active')) {
            $payload['is_active'] = $request->boolean('is_active');
        }

        $passwordUpdated = $request->filled('password');
        if ($passwordUpdated) {
            $payload['password'] = $request->string('password')->toString();
        }

        $user->update($payload);

        $newSnapshot = Arr::only($user->fresh()->toArray(), $trackedAttributes);
        $changedKeys = [];
        foreach ($trackedAttributes as $key) {
            if (($oldSnapshot[$key] ?? null) !== ($newSnapshot[$key] ?? null)) {
                $changedKeys[] = $key;
            }
        }

        if ($changedKeys !== [] || $passwordUpdated) {
            $oldValues = Arr::only($oldSnapshot, $changedKeys);
            $newValues = Arr::only($newSnapshot, $changedKeys);

            if ($passwordUpdated) {
                $newValues['password_updated'] = true;
            }

            $this->auditLogService->record(
                action: 'user.updated',
                auditable: $user,
                oldValues: $oldValues !== [] ? $oldValues : null,
                newValues: $newValues,
            );
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('tps.users.updatedSuccess', ['name' => $user->name]));
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('toggleStatus', $user);

        $oldStatus = $user->is_active;
        $user->update([
            'is_active' => ! $oldStatus,
        ]);

        $this->auditLogService->record(
            action: 'user.status_toggled',
            auditable: $user,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $user->is_active],
        );

        $messageKey = $user->is_active ? 'tps.users.activatedSuccess' : 'tps.users.deactivatedSuccess';

        return redirect()
            ->route('admin.users.index')
            ->with('status', __($messageKey, ['name' => $user->name]));
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        $oldSnapshot = Arr::only($user->toArray(), [
            'name',
            'email',
            'employee_id',
            'department',
            'role',
            'is_active',
        ]);

        $name = $user->name;
        $user->delete();

        $this->auditLogService->record(
            action: 'user.deleted',
            auditable: $user,
            oldValues: $oldSnapshot,
            newValues: null,
        );

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('tps.users.deletedSuccess', ['name' => $name]));
    }

    /**
     * @return array<string, string>
     */
    private function roleOptions(): array
    {
        return [
            User::ROLE_SUPER_ADMIN => __('tps.roles.super_admin'),
            User::ROLE_SHE => __('tps.roles.she'),
            User::ROLE_GUDANG => __('tps.roles.gudang'),
        ];
    }
}
