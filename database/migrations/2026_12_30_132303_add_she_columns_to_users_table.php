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
        Schema::table('users', function (Blueprint $table) {
            $table->string('employee_id', 50)->nullable()->unique()->after('email');
            $table->string('department', 100)->default('SHE-HRGA')->after('employee_id');
            $table->enum('role', ['super_admin', 'she', 'gudang'])->default('gudang')->index()->after('department');
            $table->boolean('is_active')->default(true)->after('role');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropIndex(['role']);
            $table->dropUnique(['employee_id']);
            $table->dropColumn(['employee_id', 'department', 'role', 'is_active']);
        });
    }
};
