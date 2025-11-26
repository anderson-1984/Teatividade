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
        Schema::create('professional_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');

            // Configurações de sessão
            $table->integer('default_session_duration')->default(60); // em minutos
            $table->integer('session_interval')->default(0); // intervalo entre sessões em minutos
            $table->integer('max_daily_sessions')->nullable(); // limite diário de atendimentos

            // Preferências de local
            $table->json('preferred_rooms')->nullable(); // salas preferidas
            $table->boolean('allows_online')->default(true);
            $table->boolean('allows_home_visit')->default(false);

            $table->timestamps();

            // Índices
            $table->unique(['user_id', 'tenant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professional_settings');
    }
};
