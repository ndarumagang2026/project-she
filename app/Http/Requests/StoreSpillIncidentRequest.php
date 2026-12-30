<?php

namespace App\Http\Requests;

use App\Models\SpillIncident;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSpillIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $nullableString = static function (mixed $value): ?string {
            $trimmed = trim((string) ($value ?? ''));

            return $trimmed !== '' ? $trimmed : null;
        };

        $wasteCategoryId = $this->input('waste_category_id');
        $storageZoneId = $this->input('storage_zone_id');

        $this->merge([
            'waste_category_id' => $wasteCategoryId !== '' && $wasteCategoryId !== null ? $wasteCategoryId : null,
            'storage_zone_id' => $storageZoneId !== '' && $storageZoneId !== null ? $storageZoneId : null,
            'chemical_name' => trim((string) $this->input('chemical_name', '')),
            'location_detail' => trim((string) $this->input('location_detail', '')),
            'volume_label' => $nullableString($this->input('volume_label')),
            'reporter_name' => trim((string) $this->input('reporter_name', '')),
            'chronology' => trim((string) $this->input('chronology', '')),
            'status' => $nullableString($this->input('status')),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'waste_category_id' => ['nullable', 'integer', 'exists:waste_categories,id'],
            'chemical_name' => ['required', 'string', 'max:200'],
            'storage_zone_id' => ['nullable', 'integer', 'exists:storage_zones,id'],
            'location_detail' => ['required', 'string', 'max:200'],
            'estimated_volume_liters' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'volume_label' => ['nullable', 'string', 'max:100'],
            'severity' => ['required', 'string', Rule::in([
                SpillIncident::SEVERITY_RINGAN,
                SpillIncident::SEVERITY_SEDANG,
                SpillIncident::SEVERITY_DARURAT_TINGGI,
            ])],
            'reporter_name' => ['required', 'string', 'max:150'],
            'chronology' => ['required', 'string', 'max:3000'],
            'status' => ['nullable', 'string', Rule::in([
                SpillIncident::STATUS_DILAPORKAN,
                SpillIncident::STATUS_DALAM_PENANGANAN,
            ])],
            'evidence_photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
