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
            $table->foreignId('tenant_id')->after('id')->constrained()->onDelete('cascade');
            $table->foreignId('profession_id')->after('tenant_id')->nullable()->constrained()->onDelete('set null');
            $table->string('role')->after('profession_id')->default('professional'); // admin, professional
            $table->string('registration_number')->after('role')->nullable(); // CRP, CREFITO, CRFa, etc
            $table->boolean('is_active')->after('registration_number')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
            $table->dropForeign(['profession_id']);
            $table->dropColumn(['tenant_id', 'profession_id', 'role', 'registration_number', 'is_active']);
        });
    }
};
