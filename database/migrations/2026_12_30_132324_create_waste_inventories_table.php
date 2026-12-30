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
        Schema::create('waste_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('batch_number', 40)->unique();
            $table->foreignId('waste_category_id')->constrained('waste_categories');
            $table->foreignId('storage_zone_id')->constrained('storage_zones');
            $table->foreignId('msds_document_id')->nullable()->constrained('msds_documents')->nullOnDelete();
            $table->decimal('weight_kg', 10, 2);
            $table->unsignedInteger('package_count');
            $table->string('package_type', 100);
            $table->date('entry_date')->index();
            $table->date('max_expiry_date')->index();
            $table->enum('status', ['stored', 'scheduled_pickup', 'disposed'])->default('stored')->index();
            $table->string('manifest_number', 100)->nullable();
            $table->timestamp('disposed_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_inventories');
    }
};
