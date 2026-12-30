<?php

namespace Database\Factories;

use App\Models\StorageZone;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteInventory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteInventory>
 */
class WasteInventoryFactory extends Factory
{
    protected $model = WasteInventory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $entryDate = now()->subDays(fake()->numberBetween(5, 40))->startOfDay();

        return [
            'batch_number' => 'B3-'.now()->format('Ym').'-'.fake()->unique()->numerify('####'),
            'waste_category_id' => WasteCategory::factory(),
            'storage_zone_id' => StorageZone::factory(),
            'msds_document_id' => null,
            'weight_kg' => fake()->randomFloat(2, 100, 1200),
            'package_count' => fake()->numberBetween(1, 10),
            'package_type' => fake()->randomElement(['Drum HDPE', 'Drum Besi', 'Jumbo Bag']),
            'entry_date' => $entryDate,
            'max_expiry_date' => $entryDate->copy()->addDays(90),
            'status' => WasteInventory::STATUS_STORED,
            'manifest_number' => null,
            'disposed_at' => null,
            'notes' => null,
            'recorded_by' => User::factory()->gudang(),
        ];
    }

    public function expiringSoon(int $remainingDays = 10): static
    {
        $entryDate = now()->subDays(90 - $remainingDays)->startOfDay();

        return $this->state(fn (array $attributes): array => [
            'entry_date' => $entryDate,
            'max_expiry_date' => now()->addDays($remainingDays)->startOfDay(),
            'status' => WasteInventory::STATUS_STORED,
        ]);
    }

    public function disposed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => WasteInventory::STATUS_DISPOSED,
            'manifest_number' => 'FES-'.now()->format('Y').'-'.fake()->numerify('#####'),
            'disposed_at' => now(),
        ]);
    }
}
