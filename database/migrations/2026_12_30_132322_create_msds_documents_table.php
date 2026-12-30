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
        Schema::create('msds_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('waste_category_id')->nullable()->constrained('waste_categories')->nullOnDelete();
            $table->string('chemical_name', 200);
            $table->string('synonyms', 255)->nullable();
            $table->string('chemical_formula', 100);
            $table->string('molecular_weight', 50)->nullable();
            $table->string('cas_number', 50);
            $table->string('un_number', 50)->nullable();
            $table->enum('signal_word', ['BAHAYA', 'PERINGATAN'])->default('BAHAYA');
            $table->json('ghs_pictograms');
            $table->text('hazard_statements');
            $table->string('composition', 255);
            $table->json('physical_properties');
            $table->json('first_aid_measures');
            $table->json('required_ppe');
            $table->text('storage_incompatibility');
            $table->string('neutralizer_agent', 200)->nullable();
            $table->string('file_path', 255)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('msds_documents');
    }
};
