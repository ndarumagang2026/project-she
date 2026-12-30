<?php

namespace App\Http\Requests;

use App\Models\SpillSop;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSpillSopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title', '')),
            'description' => trim((string) $this->input('description', '')),
            'is_active' => $this->boolean('is_active', true),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var SpillSop|null $sop */
        $sop = $this->route('sop');

        return [
            'step_number' => [
                'required',
                'integer',
                'min:1',
                'max:99',
                Rule::unique('spill_sops', 'step_number')->ignore($sop?->id),
            ],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:3000'],
            'is_active' => ['boolean'],
        ];
    }
}
