<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisposeWasteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $notes = trim((string) $this->input('notes', ''));

        $this->merge([
            'festronik_manifest_no' => trim((string) $this->input('festronik_manifest_no', '')),
            'transporter_name' => trim((string) $this->input('transporter_name', '')),
            'notes' => $notes !== '' ? $notes : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'festronik_manifest_no' => ['required', 'string', 'max:100'],
            'transporter_name' => ['required', 'string', 'max:150'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
