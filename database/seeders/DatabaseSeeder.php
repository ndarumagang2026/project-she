<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StorageZoneSeeder::class,
            WasteCategorySeeder::class,
            MsdsDocumentSeeder::class,
            WasteInventorySeeder::class,
            SpillIncidentSeeder::class,
            EmergencyAndSopSeeder::class,
            ComplianceDocumentSeeder::class,
        ]);
    }
}
