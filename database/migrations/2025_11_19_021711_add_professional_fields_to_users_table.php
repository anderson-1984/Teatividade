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
            // Apenas adicionar colunas que não existem
            // role e registration_number já existem

            $table->string('professional_type')->nullable()->after('role');
            // Types: psychologist, speech_therapist, occupational_therapist, aba_therapist, other

            $table->string('color', 7)->default('#04a4b7')->after('is_active');
            // Cor personalizada para o calendário (hex color)

            $table->string('phone')->nullable()->after('email');

            $table->text('bio')->nullable()->after('phone');
            // Descrição, especialidades, formação
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'professional_type',
                'color',
                'phone',
                'bio'
            ]);
        });
    }
};
