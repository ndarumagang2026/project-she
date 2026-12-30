<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmergencyContactRequest;
use App\Http\Requests\StoreSpillSopRequest;
use App\Models\EmergencyContact;
use App\Models\SpillSop;
use App\Services\AuditLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class EmergencySopController extends Controller
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
    ) {}

    public function index(): View
    {
        $contacts = EmergencyContact::query()->ordered()->get();
        $sops = SpillSop::query()->ordered()->get();

        return view('pages.emergency.index', [
            'title' => __('tps.emergency.title'),
            'contacts' => $contacts,
            'sops' => $sops,
            'nextContactOrder' => ((int) $contacts->max('sort_order')) + 1,
            'nextStepNumber' => ((int) $sops->max('step_number')) + 1,
        ]);
    }

    public function storeContact(StoreEmergencyContactRequest $request): RedirectResponse
    {
        $contact = EmergencyContact::query()->create($request->validated());

        $this->auditLogService->record(
            action: 'emergency_contact.created',
            auditable: $contact,
            oldValues: null,
            newValues: Arr::only($contact->toArray(), [
                'role_title',
                'organization',
                'phone_number',
                'extension_info',
                'priority_label',
                'sort_order',
                'is_active',
            ]),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.contactCreatedSuccess', ['name' => $contact->role_title]));
    }

    public function updateContact(StoreEmergencyContactRequest $request, EmergencyContact $contact): RedirectResponse
    {
        $tracked = [
            'role_title',
            'organization',
            'phone_number',
            'extension_info',
            'priority_label',
            'sort_order',
            'is_active',
        ];
        $oldValues = Arr::only($contact->toArray(), $tracked);

        $contact->update($request->validated());
        $fresh = $contact->fresh();

        $this->auditLogService->record(
            action: 'emergency_contact.updated',
            auditable: $fresh,
            oldValues: $oldValues,
            newValues: Arr::only($fresh->toArray(), $tracked),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.contactUpdatedSuccess', ['name' => $fresh->role_title]));
    }

    public function destroyContact(Request $request, EmergencyContact $contact): RedirectResponse
    {
        $title = $contact->role_title;
        $oldValues = Arr::only($contact->toArray(), [
            'role_title',
            'organization',
            'phone_number',
            'priority_label',
        ]);

        $contact->delete();

        $this->auditLogService->record(
            action: 'emergency_contact.deleted',
            auditable: $contact,
            oldValues: $oldValues,
            newValues: null,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.contactDeletedSuccess', ['name' => $title]));
    }

    public function storeSop(StoreSpillSopRequest $request): RedirectResponse
    {
        $sop = SpillSop::query()->create($request->validated());

        $this->auditLogService->record(
            action: 'spill_sop.created',
            auditable: $sop,
            oldValues: null,
            newValues: Arr::only($sop->toArray(), [
                'step_number',
                'title',
                'description',
                'is_active',
            ]),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.sopCreatedSuccess', ['step' => $sop->step_number]));
    }

    public function updateSop(StoreSpillSopRequest $request, SpillSop $sop): RedirectResponse
    {
        $tracked = ['step_number', 'title', 'description', 'is_active'];
        $oldValues = Arr::only($sop->toArray(), $tracked);

        $sop->update($request->validated());
        $fresh = $sop->fresh();

        $this->auditLogService->record(
            action: 'spill_sop.updated',
            auditable: $fresh,
            oldValues: $oldValues,
            newValues: Arr::only($fresh->toArray(), $tracked),
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.sopUpdatedSuccess', ['step' => $fresh->step_number]));
    }

    public function destroySop(Request $request, SpillSop $sop): RedirectResponse
    {
        $stepNumber = $sop->step_number;
        $oldValues = Arr::only($sop->toArray(), ['step_number', 'title', 'description']);

        $sop->delete();

        $this->auditLogService->record(
            action: 'spill_sop.deleted',
            auditable: $sop,
            oldValues: $oldValues,
            newValues: null,
            userId: (int) $request->user()->id,
        );

        return redirect()
            ->route('emergency.index')
            ->with('status', __('tps.emergency.sopDeletedSuccess', ['step' => $stepNumber]));
    }
}
