<?php

namespace Database\Seeders;

use App\Models\MsdsDocument;
use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Database\Seeder;

class WasteInventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $gudangUser = User::query()->where('email', 'budi.santoso@sanoh.co.id')->firstOrFail();
        $acidMsds = MsdsDocument::query()->where('cas_number', '7664-93-9')->first();

        $categories = WasteCategory::query()->get()->keyBy('waste_code');
        $zones = StorageZone::query()->get()->keyBy('code');

        $batches = [
            [
                'batch_number' => 'B3-202610-0001',
                'waste_code' => 'A106d',
                'zone_code' => 'Zona A-01',
                'msds_document_id' => $acidMsds?->id,
                'weight_kg' => 650.00,
                'package_count' => 3,
                'package_type' => 'Drum HDPE',
                'days_ago' => 79,
                'notes' => 'Limbah larutan asam sulfat bekas proses pickling & laboratorium. Prioritas jadwal angkut.',
            ],
            [
                'batch_number' => 'B3-202611-0002',
                'waste_code' => 'B105d',
                'zone_code' => 'Zona B-02',
                'msds_document_id' => null,
                'weight_kg' => 1800.00,
                'package_count' => 9,
                'package_type' => 'Drum Besi',
                'days_ago' => 42,
                'notes' => 'Oli bekas perawatan mesin produksi dan kompresor.',
            ],
            [
                'batch_number' => 'B3-202612-0003',
                'waste_code' => 'B110d',
                'zone_code' => 'Zona C-01',
                'msds_document_id' => null,
                'weight_kg' => 420.00,
                'package_count' => 6,
                'package_type' => 'Jumbo Bag',
                'days_ago' => 28,
                'notes' => 'Kain majun, sarung tangan, dan APD bekas terkontaminasi oli/bahan kimia.',
            ],
            [
                'batch_number' => 'B3-202611-0004',
                'waste_code' => 'A102d',
                'zone_code' => 'Zona A-03',
                'msds_document_id' => null,
                'weight_kg' => 980.00,
                'package_count' => 2,
                'package_type' => 'Palet Ikat',
                'days_ago' => 35,
                'notes' => 'Aki / baterai lead-acid bekas forklift dan unit UPS plant.',
            ],
            [
                'batch_number' => 'B3-202611-0005',
                'waste_code' => 'A108d',
                'zone_code' => 'Zona B-01',
                'msds_document_id' => null,
                'weight_kg' => 600.00,
                'package_count' => 3,
                'package_type' => 'Drum Tertutup',
                'days_ago' => 51,
                'notes' => 'Solvent dan thinner bekas pencucian lini painting.',
            ],
            [
                'batch_number' => 'B3-202610-0006',
                'waste_code' => 'B107d',
                'zone_code' => 'Zona C-02',
                'msds_document_id' => null,
                'weight_kg' => 400.00,
                'package_count' => 4,
                'package_type' => 'Box Karton Tebal',
                'days_ago' => 64,
                'notes' => 'Lampu TL bekas area produksi dan komponen elektronik rusak.',
            ],
        ];

        foreach ($batches as $batch) {
            $category = $categories->get($batch['waste_code']);
            $zone = $zones->get($batch['zone_code']);

            $entryDate = now()->subDays($batch['days_ago'])->startOfDay();
            $maxExpiryDate = $entryDate->copy()->addDays($category->max_storage_days);

            $inventory = WasteInventory::query()->updateOrCreate(
                ['batch_number' => $batch['batch_number']],
                [
                    'waste_category_id' => $category->id,
                    'storage_zone_id' => $zone->id,
                    'msds_document_id' => $batch['msds_document_id'],
                    'weight_kg' => $batch['weight_kg'],
                    'package_count' => $batch['package_count'],
                    'package_type' => $batch['package_type'],
                    'entry_date' => $entryDate->toDateString(),
                    'max_expiry_date' => $maxExpiryDate->toDateString(),
                    'status' => WasteInventory::STATUS_STORED,
                    'manifest_number' => null,
                    'disposed_at' => null,
                    'notes' => $batch['notes'],
                    'recorded_by' => $gudangUser->id,
                ]
            );

            WasteTransaction::query()->updateOrCreate(
                [
                    'waste_inventory_id' => $inventory->id,
                    'transaction_type' => WasteTransaction::TYPE_IN,
                ],
                [
                    'weight_kg' => $batch['weight_kg'],
                    'transaction_date' => $entryDate->toDateString(),
                    'festronik_manifest_no' => null,
                    'transporter_name' => null,
                    'notes' => 'Penerimaan awal batch '.$batch['batch_number'].' di '.$zone->code,
                    'created_by' => $gudangUser->id,
                ]
            );
        }
    }
}
