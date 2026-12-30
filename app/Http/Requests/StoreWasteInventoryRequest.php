<?php

namespace App\Http\Requests;

use App\Models\WasteInventory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWasteInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $notes = trim((string) $this->input('notes', ''));
        $msdsId = $this->input('msds_document_id');

        $this->merge([
            'package_type' => trim((string) $this->input('package_type', '')),
            'msds_document_id' => $msdsId !== '' && $msdsId !== null ? $msdsId : null,
            'notes' => $notes !== '' ? $notes : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'waste_category_id' => ['required', 'integer', 'exists:waste_categories,id'],
            'storage_zone_id' => ['required', 'integer', 'exists:storage_zones,id'],
            'msds_document_id' => ['nullable', 'integer', 'exists:msds_documents,id'],
            'weight_kg' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'package_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'package_type' => ['required', 'string', 'max:100'],
            'entry_date' => ['required', 'date', 'before_or_equal:today'],
            'status' => ['sometimes', 'string', Rule::in([
                WasteInventory::STATUS_STORED,
                WasteInventory::STATUS_SCHEDULED_PICKUP,
            ])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
