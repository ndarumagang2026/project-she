<?php

namespace Database\Factories;

use App\Models\SpillSop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SpillSop>
 */
class SpillSopFactory extends Factory
{
    protected $model = SpillSop::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'step_number' => fake()->unique()->numberBetween(1, 50),
            'title' => 'Langkah SOP '.fake()->words(3, true),
            'description' => fake()->sentence(12),
            'is_active' => true,
        ];
    }
}
