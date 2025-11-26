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
        Schema::create('patient_guardian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('guardian_id')->constrained()->onDelete('cascade');
            $table->string('relationship'); // pai, mãe, responsável, avô, avó, etc
            $table->boolean('is_primary')->default(false); // Responsável principal
            $table->boolean('can_authorize')->default(true); // Pode autorizar tratamentos
            $table->timestamps();

            // Garantir que não haja duplicatas
            $table->unique(['patient_id', 'guardian_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_guardian');
    }
};
