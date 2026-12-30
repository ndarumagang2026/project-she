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
        Schema::create('spill_incidents', function (Blueprint $table) {
            $table->id();
            $table->string('incident_code', 30)->unique();
            $table->foreignId('waste_category_id')->nullable()->constrained('waste_categories')->nullOnDelete();
            $table->string('chemical_name', 200);
            $table->foreignId('storage_zone_id')->nullable()->constrained('storage_zones')->nullOnDelete();
            $table->string('location_detail', 200);
            $table->decimal('estimated_volume_liters', 8, 2);
            $table->string('volume_label', 100);
            $table->enum('severity', ['ringan', 'sedang', 'darurat_tinggi']);
            $table->boolean('requires_dlh_report')->default(false);
            $table->string('reporter_name', 150);
            $table->text('chronology');
            $table->text('corrective_action')->nullable();
            $table->string('evidence_photo_path', 255)->nullable();
            $table->enum('status', ['dilaporkan', 'dalam_penanganan', 'selesai'])->default('dalam_penanganan')->index();
            $table->timestamp('reported_at');
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spill_incidents');
    }
};
