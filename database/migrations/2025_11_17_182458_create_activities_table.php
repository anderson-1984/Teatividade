<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('tenant_id')->index();

            // 🔹 FK correta para activity_categories
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('activity_categories')
                ->nullOnDelete();

            // 🔹 Usuário que criou a atividade
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title');
            $table->string('short_goal')->nullable(); // objetivo curto

            $table->text('description')->nullable();

            // área de habilidade (ABA)
            $table->enum('skill_area', [
                'comunicacao',
                'social',
                'motora_fina',
                'motora_grossa',
                'academica',
                'autocuidado',
                'comportamento',
            ])->nullable();

            $table->enum('difficulty_level', ['facil', 'medio', 'dificil'])->default('facil');

            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();

            $table->enum('setting', ['casa', 'escola', 'clinica', 'comunidade'])->nullable();

            $table->text('materials')->nullable();                 // materiais necessários
            $table->longText('instructions_therapist')->nullable();// como aplicar (terapeuta)
            $table->longText('instructions_family')->nullable();  // orientação para família
            $table->text('reinforcement_tips')->nullable();       // sugestões de reforço

            $table->enum('measurement_type', [
                'marcacao_simples',
                'tentativas',
                'frequencia',
                'duracao',
            ])->nullable();

            $table->text('mastery_criteria')->nullable();
            $table->unsignedSmallInteger('estimated_duration_minutes')->nullable();

            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->boolean('is_global')->default(false); // se quiser biblioteca global

            $table->timestamps();

            // se/quando tiver tenants e users:
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
