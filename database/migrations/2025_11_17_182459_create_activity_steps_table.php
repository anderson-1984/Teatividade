<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('activity_id')->index();

            $table->unsignedSmallInteger('step_number')->default(1);
            $table->text('description'); // o que fazer nesse passo

            $table->enum('prompt_type', [
                'nenhum',
                'verbal',
                'gestual',
                'modelagem',
                'fisico',
            ])->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_steps');
    }
};
