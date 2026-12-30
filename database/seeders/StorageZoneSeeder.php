<?php

namespace Database\Seeders;

use App\Models\StorageZone;
use Illuminate\Database\Seeder;

class StorageZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            [
                'code' => 'Zona A-01',
                'name' => 'Area Korosif & Asam',
                'hazard_category' => 'Korosif',
                'capacity_kg' => 1500.00,
                'safety_facilities' => 'Lantai epoxy tahan asam, bak penampung kebocoran (secondary containment 110%), emergency eye wash & safety shower, dipisahkan dari bahan basa.',
            ],
            [
                'code' => 'Zona A-03',
                'name' => 'Area Korosif Aki Bekas',
                'hazard_category' => 'Korosif',
                'capacity_kg' => 1500.00,
                'safety_facilities' => 'Palet HDPE tahan asam, tanggul pembatas tumpahan elektrolit, ventilasi alami, dan spill kit penetral asam.',
            ],
            [
                'code' => 'Zona B-01',
                'name' => 'Area Solvent & Thinner',
                'hazard_category' => 'Mudah Terbakar',
                'capacity_kg' => 1000.00,
                'safety_facilities' => 'Sistem grounding anti-statis, detektor asap & panas, APAR CO2 & Dry Chemical Powder, lampu explosion-proof, dan ventilasi udara silang.',
            ],
            [
                'code' => 'Zona B-02',
                'name' => 'Area Drum Oli Bekas',
                'hazard_category' => 'Mudah Terbakar',
                'capacity_kg' => 2500.00,
                'safety_facilities' => 'Spill pallet baja kapasitas 110%, oil absorbent boom & pad, APAR Dry Chemical Powder, dan saluran sump pit kedap air.',
            ],
            [
                'code' => 'Zona C-01',
                'name' => 'Area Padatan & Majun Terkontaminasi',
                'hazard_category' => 'Beracun',
                'capacity_kg' => 750.00,
                'safety_facilities' => 'Palet kayu/HDPE kering, kemasan jumbo bag tertutup rapat berlabel simbol B3 beracun, serta penerangan dan akses forklift memadai.',
            ],
            [
                'code' => 'Zona C-02',
                'name' => 'Area Lampu TL & Elektronik Bekas',
                'hazard_category' => 'Beracun',
                'capacity_kg' => 750.00,
                'safety_facilities' => 'Rak penyimpanan kering anti-benturan, boks karton tebal bersekat, dan simbol B3 limbah merkuri/elektronik.',
            ],
        ];

        foreach ($zones as $zone) {
            StorageZone::query()->updateOrCreate(
                ['code' => $zone['code']],
                $zone
            );
        }
    }
}
