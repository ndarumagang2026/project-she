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
        Schema::create('compliance_documents', function (Blueprint $table) {
            $table->id();
            $table->enum('doc_group', ['perizinan', 'iso'])->index();
            $table->string('doc_code', 60)->unique();
            $table->string('title', 200);
            $table->string('registration_number', 120);
            $table->string('issuer', 200);
            $table->date('issue_date')->nullable();
            $table->date('valid_until_date')->nullable();
            $table->string('valid_until_label', 150);
            $table->enum('status', ['aktif', 'akan_berakhir', 'kedaluwarsa'])->default('aktif')->index();
            $table->text('summary');
            $table->string('file_path', 255)->nullable();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compliance_documents');
    }
};
