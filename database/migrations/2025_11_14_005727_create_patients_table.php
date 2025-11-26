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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->date('birth_date');
            $table->string('gender')->nullable();
            $table->string('cpf')->nullable();
            $table->string('health_insurance')->nullable();
            $table->string('health_insurance_number')->nullable();

            // Dados médicos
            $table->text('diagnosis')->nullable();
            $table->text('medications')->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_history')->nullable();

            // Status
            $table->boolean('is_active')->default(true);
            $table->date('admission_date')->nullable();
            $table->date('discharge_date')->nullable();

            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
