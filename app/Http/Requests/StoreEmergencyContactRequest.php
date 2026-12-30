<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmergencyContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $extensionInfo = trim((string) $this->input('extension_info', ''));
        $sortOrder = $this->input('sort_order');

        $this->merge([
            'role_title' => trim((string) $this->input('role_title', '')),
            'organization' => trim((string) $this->input('organization', '')),
            'phone_number' => trim((string) $this->input('phone_number', '')),
            'extension_info' => $extensionInfo !== '' ? $extensionInfo : null,
            'priority_label' => trim((string) $this->input('priority_label', '')),
            'sort_order' => $sortOrder !== '' && $sortOrder !== null ? (int) $sortOrder : 0,
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'role_title' => ['required', 'string', 'max:180'],
            'organization' => ['required', 'string', 'max:200'],
            'phone_number' => ['required', 'string', 'max:50'],
            'extension_info' => ['nullable', 'string', 'max:100'],
            'priority_label' => ['required', 'string', 'max:60'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active' => ['boolean'],
        ];
    }
}
