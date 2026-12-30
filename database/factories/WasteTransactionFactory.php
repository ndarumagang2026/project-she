<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\WasteInventory;
use App\Models\WasteTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WasteTransaction>
 */
class WasteTransactionFactory extends Factory
{
    protected $model = WasteTransaction::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'waste_inventory_id' => WasteInventory::factory(),
            'transaction_type' => WasteTransaction::TYPE_IN,
            'weight_kg' => fake()->randomFloat(2, 50, 800),
            'transaction_date' => now()->toDateString(),
            'festronik_manifest_no' => null,
            'transporter_name' => null,
            'notes' => 'Pencatatan transaksi limbah B3.',
            'created_by' => User::factory()->gudang(),
        ];
    }
}
