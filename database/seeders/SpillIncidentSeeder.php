<?php

namespace Database\Seeders;

use App\Models\SpillIncident;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class SpillIncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sheUser = User::query()->where('email', 'andi.rahmat@sanoh.co.id')->firstOrFail();
        $gudangUser = User::query()->where('email', 'budi.santoso@sanoh.co.id')->firstOrFail();

        $acidCategory = WasteCategory::query()->where('waste_code', 'A106d')->first();
        $oilCategory = WasteCategory::query()->where('waste_code', 'B105d')->first();
        $zoneA01 = StorageZone::query()->where('code', 'Zona A-01')->first();
        $zoneB02 = StorageZone::query()->where('code', 'Zona B-02')->first();

        $incidents = [
            [
                'incident_code' => 'SPL-2026-014',
                'waste_category_id' => $acidCategory?->id,
                'chemical_name' => 'Asam Sulfat Pekat (H₂SO₄ 98%) - Kode A106d',
                'storage_zone_id' => $zoneA01?->id,
                'location_detail' => 'Zona A-01 (Rak Asam Korosif)',
                'estimated_volume_liters' => 2.50,
                'volume_label' => '± 2,5 Liter',
                'severity' => SpillIncident::SEVERITY_RINGAN,
                'requires_dlh_report' => false,
                'reporter_name' => 'Rizky Pratama (Teknisi Lab)',
                'chronology' => 'Tetesan pada sambungan keran transfer drum ke-2 tertampung di dalam bak secondary containment.',
                'corrective_action' => 'Tumpahan telah dinetralisir menggunakan Soda Ash (Na2CO3) hingga pH netral, diserap dengan chemical absorbent pad, dikemas sebagai limbah B110d, dan keran transfer telah diganti.',
                'evidence_photo_path' => null,
                'status' => SpillIncident::STATUS_SELESAI,
                'reported_at' => now()->subDays(2)->setTime(9, 15),
                'resolved_at' => now()->subDays(2)->setTime(10, 30),
                'resolved_by' => $sheUser->id,
                'created_by' => $gudangUser->id,
            ],
            [
                'incident_code' => 'SPL-2026-015',
                'waste_category_id' => $oilCategory?->id,
                'chemical_name' => 'Minyak Pelumas / Oli Bekas - Kode B105d',
                'storage_zone_id' => $zoneB02?->id,
                'location_detail' => 'Area Bongkar Muat TPS B3',
                'estimated_volume_liters' => 8.00,
                'volume_label' => '± 8 Liter',
                'severity' => SpillIncident::SEVERITY_SEDANG,
                'requires_dlh_report' => false,
                'reporter_name' => 'Hendra Wijaya (Logistik)',
                'chronology' => 'Tutup drum kurang rapat saat pemindahan forklift sehingga merembes ke lantai epoxy. Sedang dibendung dengan Oil Absorbent Boom.',
                'corrective_action' => null,
                'evidence_photo_path' => null,
                'status' => SpillIncident::STATUS_DALAM_PENANGANAN,
                'reported_at' => now()->subHours(3),
                'resolved_at' => null,
                'resolved_by' => null,
                'created_by' => $gudangUser->id,
            ],
        ];

        foreach ($incidents as $incident) {
            SpillIncident::query()->updateOrCreate(
                ['incident_code' => $incident['incident_code']],
                $incident
            );
        }
    }
}
