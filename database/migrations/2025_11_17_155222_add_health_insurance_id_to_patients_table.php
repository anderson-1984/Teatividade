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
        Schema::table('patients', function (Blueprint $table) {
            $table->foreignId('health_insurance_id')->nullable()->after('cpf')->constrained()->onDelete('set null');
            $table->dropColumn('health_insurance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['health_insurance_id']);
            $table->dropColumn('health_insurance_id');
            $table->string('health_insurance')->nullable()->after('cpf');
        });
    }
};
