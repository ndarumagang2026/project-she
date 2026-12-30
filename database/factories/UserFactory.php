<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'employee_id' => 'SNH-'.fake()->unique()->numerify('####'),
            'department' => 'SHE-HRGA',
            'role' => User::ROLE_GUDANG,
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }

    public function superAdmin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_SUPER_ADMIN,
            'department' => 'IT & SHE-HRGA',
        ]);
    }

    public function she(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_SHE,
            'department' => 'SHE-HRGA',
        ]);
    }

    public function gudang(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => User::ROLE_GUDANG,
            'department' => 'Logistik TPS B3',
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
