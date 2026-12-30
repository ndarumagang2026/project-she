<?php

namespace Database\Factories;

use App\Models\StorageZone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StorageZone>
 */
class StorageZoneFactory extends Factory
{
    protected $model = StorageZone::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'Zona '.fake()->randomElement(['A', 'B', 'C']).'-'.fake()->unique()->numerify('##'),
            'name' => 'Area Penyimpanan '.fake()->words(2, true),
            'hazard_category' => fake()->randomElement(['Korosif', 'Mudah Terbakar', 'Beracun']),
            'capacity_kg' => fake()->randomElement([1000.00, 1500.00, 2000.00]),
            'safety_facilities' => 'Lantai epoxy kedap air, secondary containment 110%, APAR, dan ventilasi silang.',
        ];
    }
}
