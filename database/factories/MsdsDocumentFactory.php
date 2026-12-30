<?php

namespace Database\Factories;

use App\Models\MsdsDocument;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MsdsDocument>
 */
class MsdsDocumentFactory extends Factory
{
    protected $model = MsdsDocument::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'waste_category_id' => WasteCategory::factory(),
            'chemical_name' => 'Bahan Kimia '.fake()->words(2, true),
            'synonyms' => fake()->words(2, true),
            'chemical_formula' => 'H2SO4',
            'molecular_weight' => '98,08 g/mol',
            'cas_number' => fake()->numerify('####-##-#'),
            'un_number' => 'UN '.fake()->numerify('####'),
            'signal_word' => fake()->randomElement(['BAHAYA', 'PERINGATAN']),
            'ghs_pictograms' => ['GHS05', 'GHS06'],
            'hazard_statements' => 'H314: Menyebabkan kulit terbakar parah dan kerusakan mata berat.',
            'composition' => 'Konsentrasi utama 95% - 98%',
            'physical_properties' => [
                'form_color' => 'Cairan tidak berwarna',
                'odor' => 'Tidak berbau',
                'ph' => '< 1,0',
                'boiling_point' => '337 °C',
                'melting_point' => '10 °C',
                'specific_gravity' => '1,84 g/cm³',
                'solubility' => 'Larut sempurna dalam air',
            ],
            'first_aid_measures' => [
                'eye_contact' => 'Bilas mata dengan air mengalir minimal 15-30 menit.',
                'skin_contact' => 'Bilas kulit dengan air mengalir minimal 20 menit.',
                'inhalation' => 'Pindahkan korban ke udara segar.',
                'ingestion' => 'Jangan memancing muntah. Segera rujuk ke rumah sakit.',
            ],
            'required_ppe' => [
                'eye_face' => 'Chemical Splash Goggles + Full Face Shield',
                'hands' => 'Sarung tangan Neoprene / Butyl Rubber',
                'body_feet' => 'Apron tahan asam dan sepatu boot PVC',
                'respiratory' => 'Respirator cartridge Acid Gas',
            ],
            'storage_incompatibility' => 'Jauhkan dari air langsung, basa kuat, dan logam reaktif.',
            'neutralizer_agent' => 'Soda Ash (Na2CO3)',
            'file_path' => null,
            'is_featured' => false,
            'created_by' => User::factory()->she(),
            'updated_by' => null,
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_featured' => true,
        ]);
    }
}
