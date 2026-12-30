<?php

namespace Database\Factories;

use App\Models\SpillIncident;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpillIncident>
 */
class SpillIncidentFactory extends Factory
{
    protected $model = SpillIncident::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $volume = fake()->randomFloat(2, 1, 15);

        return [
            'incident_code' => 'SPL-'.now()->format('Y').'-'.fake()->unique()->numerify('###'),
            'waste_category_id' => WasteCategory::factory(),
            'chemical_name' => 'Asam Sulfat Pekat (H2SO4 98%)',
            'storage_zone_id' => StorageZone::factory(),
            'location_detail' => 'Zona A-01 (Rak Asam Korosif)',
            'estimated_volume_liters' => $volume,
            'volume_label' => '± '.$volume.' Liter',
            'severity' => SpillIncident::SEVERITY_RINGAN,
            'requires_dlh_report' => false,
            'reporter_name' => fake()->name(),
            'chronology' => 'Terjadi rembesan kecil pada sambungan kemasan saat pemindahan.',
            'corrective_action' => null,
            'evidence_photo_path' => null,
            'status' => SpillIncident::STATUS_DALAM_PENANGANAN,
            'reported_at' => now(),
            'resolved_at' => null,
            'resolved_by' => null,
            'created_by' => User::factory()->gudang(),
        ];
    }

    public function resolved(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => SpillIncident::STATUS_SELESAI,
            'corrective_action' => 'Area telah dibendung, dinetralisir, dan didekontaminasi sesuai SOP.',
            'resolved_at' => now(),
            'resolved_by' => User::factory()->she(),
        ]);
    }
}
