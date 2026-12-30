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
        Schema::create('waste_categories', function (Blueprint $table) {
            $table->id();
            $table->string('waste_code', 20)->unique();
            $table->string('name', 200);
            $table->enum('hazard_characteristic', [
                'Korosif',
                'Mudah Terbakar',
                'Beracun',
                'Reaktif',
                'Infeksius',
                'Berbahaya Lingkungan',
            ]);
            $table->unsignedSmallInteger('max_storage_days')->default(90);
            $table->string('default_packaging', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_categories');
    }
};
