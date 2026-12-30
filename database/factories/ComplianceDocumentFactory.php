<?php

namespace Database\Factories;

use App\Models\ComplianceDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ComplianceDocument>
 */
class ComplianceDocumentFactory extends Factory
{
    protected $model = ComplianceDocument::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'doc_group' => fake()->randomElement([ComplianceDocument::GROUP_PERIZINAN, ComplianceDocument::GROUP_ISO]),
            'doc_code' => 'DOC-'.fake()->unique()->numerify('####'),
            'title' => 'Dokumen Kepatuhan '.fake()->words(3, true),
            'registration_number' => 'REG-'.now()->format('Y').'-'.fake()->numerify('####'),
            'issuer' => 'Dinas Lingkungan Hidup (DLH)',
            'issue_date' => now()->subYear()->toDateString(),
            'valid_until_date' => now()->addYears(2)->toDateString(),
            'valid_until_label' => now()->addYears(2)->translatedFormat('d F Y'),
            'status' => ComplianceDocument::STATUS_AKTIF,
            'summary' => fake()->paragraph(),
            'file_path' => null,
            'uploaded_by' => User::factory()->she(),
        ];
    }
}
