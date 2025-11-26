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
        Schema::create('professional_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');

            // 0 = Domingo, 1 = Segunda, 2 = Terça, ..., 6 = Sábado
            $table->tinyInteger('day_of_week')->comment('0=Dom, 1=Seg, 2=Ter, 3=Qua, 4=Qui, 5=Sex, 6=Sab');

            $table->time('start_time')->comment('Horário de início do expediente');
            $table->time('end_time')->comment('Horário de término do expediente');

            // Permite múltiplos períodos no mesmo dia (ex: manhã e tarde)
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Índices
            $table->index(['user_id', 'tenant_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_schedules');
    }
};
