<?php

namespace Database\Factories;

use App\Models\WasteCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteCategory>
 */
class WasteCategoryFactory extends Factory
{
    protected $model = WasteCategory::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'waste_code' => fake()->randomElement(['A', 'B']).fake()->unique()->numerify('###').'d',
            'name' => 'Limbah B3 '.fake()->words(3, true),
            'hazard_characteristic' => fake()->randomElement(['Korosif', 'Mudah Terbakar', 'Beracun', 'Reaktif', 'Infeksius', 'Berbahaya Lingkungan']),
            'max_storage_days' => fake()->randomElement([90, 180, 365]),
            'default_packaging' => fake()->randomElement(['Drum HDPE', 'Drum Besi', 'Jumbo Bag', 'Palet Ikat']),
        ];
    }
}
