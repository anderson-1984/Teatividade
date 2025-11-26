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
        Schema::create('professional_unavailabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');

            // Tipo de indisponibilidade
            $table->enum('type', ['vacation', 'sick_leave', 'personal', 'training', 'block', 'other'])
                  ->default('block')
                  ->comment('Tipo: férias, licença médica, pessoal, treinamento, bloqueio, outro');

            // Período de indisponibilidade
            $table->date('start_date')->comment('Data de início da indisponibilidade');
            $table->date('end_date')->comment('Data de término da indisponibilidade');

            // Horários específicos (opcional - se null, é o dia todo)
            $table->time('start_time')->nullable()->comment('Horário de início (se apenas parte do dia)');
            $table->time('end_time')->nullable()->comment('Horário de término (se apenas parte do dia)');

            // Informações adicionais
            $table->string('title')->nullable()->comment('Título/motivo da indisponibilidade');
            $table->text('notes')->nullable()->comment('Observações adicionais');

            // Se vai bloquear automaticamente sessões agendadas
            $table->boolean('auto_cancel_sessions')->default(false);

            $table->timestamps();

            // Índices para performance
            $table->index(['user_id', 'tenant_id', 'start_date', 'end_date'], 'prof_unavail_dates_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_unavailabilities');
    }
};
