<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('waste_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waste_inventory_id')->constrained('waste_inventories')->cascadeOnDelete();
            $table->enum('transaction_type', ['in', 'out', 'adjustment']);
            $table->decimal('weight_kg', 10, 2);
            $table->date('transaction_date')->index();
            $table->string('festronik_manifest_no', 100)->nullable();
            $table->string('transporter_name', 150)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_transactions');
    }
};
