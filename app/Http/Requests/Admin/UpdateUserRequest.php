<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');

        return $targetUser instanceof User && ($this->user()?->can('update', $targetUser) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $employeeId = trim((string) $this->input('employee_id', ''));

        $normalized = [
            'name' => trim((string) $this->input('name', '')),
            'email' => mb_strtolower(trim((string) $this->input('email', ''))),
            'employee_id' => $employeeId !== '' ? $employeeId : null,
            'department' => trim((string) $this->input('department', 'SHE-HRGA')) ?: 'SHE-HRGA',
        ];

        if ($this->has('is_active')) {
            $normalized['is_active'] = $this->boolean('is_active');
        }

        if ($this->filled('password') === false) {
            $normalized['password'] = null;
        }

        $this->merge($normalized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var User $targetUser */
        $targetUser = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($targetUser->id)],
            'employee_id' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_id')->ignore($targetUser->id)],
            'department' => ['required', 'string', 'max:100'],
            'role' => ['required', 'string', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_SHE, User::ROLE_GUDANG])],
            'is_active' => ['sometimes', 'boolean'],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $targetUser = $this->route('user');

                if (! $targetUser instanceof User || ! $this->user()?->is($targetUser)) {
                    return;
                }

                if ($this->has('is_active') && ! $this->boolean('is_active')) {
                    $validator->errors()->add('is_active', __('tps.users.cannotDeactivateSelf'));
                }

                if ($this->input('role') !== User::ROLE_SUPER_ADMIN) {
                    $validator->errors()->add('role', __('tps.users.cannotDemoteSelf'));
                }
            },
        ];
    }
}
