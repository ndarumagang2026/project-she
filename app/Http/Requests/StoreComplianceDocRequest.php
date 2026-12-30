<?php

namespace App\Http\Requests;

use App\Models\ComplianceDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplianceDocRequest extends FormRequest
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

        $this->merge([
            'doc_code' => strtoupper(trim((string) $this->input('doc_code', ''))),
            'title' => trim((string) $this->input('title', '')),
            'registration_number' => trim((string) $this->input('registration_number', '')),
            'issuer' => trim((string) $this->input('issuer', '')),
            'issue_date' => $nullableString($this->input('issue_date')),
            'valid_until_date' => $nullableString($this->input('valid_until_date')),
            'valid_until_label' => trim((string) $this->input('valid_until_label', '')),
            'summary' => trim((string) $this->input('summary', '')),
            'remove_file' => $this->boolean('remove_file'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var ComplianceDocument|null $document */
        $document = $this->route('document');

        $validUntilRules = ['nullable', 'date'];
        if ($this->filled('issue_date')) {
            $validUntilRules[] = 'after_or_equal:issue_date';
        }

        return [
            'doc_group' => ['required', 'string', Rule::in([
                ComplianceDocument::GROUP_PERIZINAN,
                ComplianceDocument::GROUP_ISO,
            ])],
            'doc_code' => [
                'required',
                'string',
                'max:60',
                Rule::unique('compliance_documents', 'doc_code')->ignore($document?->id),
            ],
            'title' => ['required', 'string', 'max:200'],
            'registration_number' => ['required', 'string', 'max:120'],
            'issuer' => ['required', 'string', 'max:200'],
            'issue_date' => ['nullable', 'date'],
            'valid_until_date' => $validUntilRules,
            'valid_until_label' => ['required', 'string', 'max:150'],
            'status' => ['required', 'string', Rule::in([
                ComplianceDocument::STATUS_AKTIF,
                ComplianceDocument::STATUS_AKAN_BERAKHIR,
                ComplianceDocument::STATUS_KEDALUWARSA,
            ])],
            'summary' => ['required', 'string', 'max:3000'],
            'remove_file' => ['boolean'],
            'document_file' => ['nullable', 'file', 'mimetypes:application/pdf', 'mimes:pdf', 'max:10240'],
        ];
    }
}
