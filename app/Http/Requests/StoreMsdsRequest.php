<?php

namespace App\Http\Requests;

use App\Models\MsdsDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMsdsRequest extends FormRequest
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

        $this->merge([
            'waste_category_id' => $wasteCategoryId !== '' && $wasteCategoryId !== null ? $wasteCategoryId : null,
            'chemical_name' => trim((string) $this->input('chemical_name', '')),
            'synonyms' => $nullableString($this->input('synonyms')),
            'chemical_formula' => trim((string) $this->input('chemical_formula', '')),
            'molecular_weight' => $nullableString($this->input('molecular_weight')),
            'cas_number' => trim((string) $this->input('cas_number', '')),
            'un_number' => $nullableString($this->input('un_number')),
            'hazard_statements' => trim((string) $this->input('hazard_statements', '')),
            'composition' => trim((string) $this->input('composition', '')),
            'storage_incompatibility' => trim((string) $this->input('storage_incompatibility', '')),
            'neutralizer_agent' => $nullableString($this->input('neutralizer_agent')),
            'is_featured' => $this->boolean('is_featured'),
            'remove_file' => $this->boolean('remove_file'),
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
            'synonyms' => ['nullable', 'string', 'max:255'],
            'chemical_formula' => ['required', 'string', 'max:100'],
            'molecular_weight' => ['nullable', 'string', 'max:50'],
            'cas_number' => ['required', 'string', 'max:50'],
            'un_number' => ['nullable', 'string', 'max:50'],
            'signal_word' => ['required', 'string', Rule::in([
                MsdsDocument::SIGNAL_BAHAYA,
                MsdsDocument::SIGNAL_PERINGATAN,
            ])],
            'ghs_pictograms' => ['required', 'array', 'min:1'],
            'ghs_pictograms.*' => ['required', 'string', Rule::in(array_keys(MsdsDocument::GHS_PICTOGRAMS))],
            'hazard_statements' => ['required', 'string', 'max:2000'],
            'composition' => ['required', 'string', 'max:255'],

            'physical_properties' => ['required', 'array'],
            'physical_properties.form_color' => ['required', 'string', 'max:255'],
            'physical_properties.odor' => ['nullable', 'string', 'max:255'],
            'physical_properties.ph' => ['nullable', 'string', 'max:100'],
            'physical_properties.boiling_point' => ['nullable', 'string', 'max:100'],
            'physical_properties.melting_point' => ['nullable', 'string', 'max:100'],
            'physical_properties.specific_gravity' => ['nullable', 'string', 'max:100'],
            'physical_properties.solubility' => ['nullable', 'string', 'max:255'],

            'first_aid_measures' => ['required', 'array'],
            'first_aid_measures.eye_contact' => ['required', 'string', 'max:1000'],
            'first_aid_measures.skin_contact' => ['required', 'string', 'max:1000'],
            'first_aid_measures.inhalation' => ['required', 'string', 'max:1000'],
            'first_aid_measures.ingestion' => ['required', 'string', 'max:1000'],

            'required_ppe' => ['required', 'array'],
            'required_ppe.eye_face' => ['required', 'string', 'max:500'],
            'required_ppe.hands' => ['required', 'string', 'max:500'],
            'required_ppe.body_feet' => ['required', 'string', 'max:500'],
            'required_ppe.respiratory' => ['required', 'string', 'max:500'],

            'storage_incompatibility' => ['required', 'string', 'max:2000'],
            'neutralizer_agent' => ['nullable', 'string', 'max:200'],
            'is_featured' => ['boolean'],
            'remove_file' => ['boolean'],
            'msds_file' => ['nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
        ];
    }
}
