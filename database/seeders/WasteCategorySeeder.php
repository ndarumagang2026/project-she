<?php

namespace Database\Seeders;

use App\Models\WasteCategory;
use Illuminate\Database\Seeder;

class WasteCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'waste_code' => 'A106d',
                'name' => 'Asam Sulfat Bekas (H₂SO₄ 98%)',
                'hazard_characteristic' => 'Korosif',
                'max_storage_days' => 90,
                'default_packaging' => 'Drum HDPE',
            ],
            [
                'waste_code' => 'B105d',
                'name' => 'Minyak Pelumas / Oli Bekas',
                'hazard_characteristic' => 'Mudah Terbakar',
                'max_storage_days' => 180,
                'default_packaging' => 'Drum Besi',
            ],
            [
                'waste_code' => 'B110d',
                'name' => 'Kain Majun & APD Terkontaminasi B3',
                'hazard_characteristic' => 'Beracun',
                'max_storage_days' => 180,
                'default_packaging' => 'Jumbo Bag',
            ],
            [
                'waste_code' => 'A102d',
                'name' => 'Aki / Baterai Bekas (Lead Acid)',
                'hazard_characteristic' => 'Korosif',
                'max_storage_days' => 90,
                'default_packaging' => 'Palet Ikat',
            ],
            [
                'waste_code' => 'A108d',
                'name' => 'Limbah Solvent / Thinner Bekas',
                'hazard_characteristic' => 'Mudah Terbakar',
                'max_storage_days' => 90,
                'default_packaging' => 'Drum Tertutup',
            ],
            [
                'waste_code' => 'B107d',
                'name' => 'Lampu TL & Limbah Elektronik Bekas',
                'hazard_characteristic' => 'Beracun',
                'max_storage_days' => 365,
                'default_packaging' => 'Box Karton Tebal',
            ],
        ];

        foreach ($categories as $category) {
            WasteCategory::query()->updateOrCreate(
                ['waste_code' => $category['waste_code']],
                $category
            );
        }
    }
}
