<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdatePasswordRequest;
use App\Http\Requests\Profile\UpdateProfileRequest;
use App\Services\AuditLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(private readonly AuditLogService $auditLogService) {}

    public function edit(Request $request): View
    {
        return view('pages.profile', [
            'title' => __('tps.profile.title'),
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $oldName = $user->name;

        $user->update($request->safe()->only(['name']));

        if ($oldName !== $user->name) {
            $this->auditLogService->record(
                action: 'profile.updated',
                auditable: $user,
                oldValues: ['name' => $oldName],
                newValues: ['name' => $user->name],
            );
        }

        return redirect()
            ->route('profile.edit')
            ->with('status', __('tps.profile.updatedSuccess'));
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => $request->string('password')->toString(),
        ]);

        $this->auditLogService->record(
            action: 'profile.password_updated',
            auditable: $user,
        );

        return redirect()
            ->route('profile.edit')
            ->with('password_status', __('tps.profile.passwordUpdatedSuccess'));
    }
}
