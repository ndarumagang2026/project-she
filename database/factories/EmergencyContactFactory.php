<?php

namespace Database\Factories;

use App\Models\EmergencyContact;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmergencyContact>
 */
class EmergencyContactFactory extends Factory
{
    protected $model = EmergencyContact::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'role_title' => 'Tim Tanggap Darurat '.fake()->word(),
            'organization' => 'PT Sanoh Indonesia',
            'phone_number' => fake()->numerify('0812-####-####'),
            'extension_info' => 'Ext. '.fake()->numerify('###'),
            'priority_label' => 'Utama Internal',
            'sort_order' => fake()->numberBetween(1, 10),
            'is_active' => true,
        ];
    }
}
