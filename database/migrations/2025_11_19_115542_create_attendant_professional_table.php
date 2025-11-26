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
        Schema::create('attendant_professional', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('professional_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');

            // Permissões específicas
            $table->boolean('can_view_schedule')->default(true)->comment('Pode visualizar agenda');
            $table->boolean('can_create_sessions')->default(true)->comment('Pode criar sessões');
            $table->boolean('can_edit_sessions')->default(true)->comment('Pode editar sessões');
            $table->boolean('can_cancel_sessions')->default(true)->comment('Pode cancelar sessões');
            $table->boolean('can_manage_unavailability')->default(false)->comment('Pode gerenciar indisponibilidades');

            $table->timestamps();

            // Índices
            $table->unique(['attendant_id', 'professional_id']);
            $table->index(['tenant_id', 'professional_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendant_professional');
    }
};
