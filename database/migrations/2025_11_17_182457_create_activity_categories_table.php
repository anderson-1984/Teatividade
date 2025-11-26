<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activity_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tenant_id')->index();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color', 20)->nullable(); // ex: #04a4b7
            $table->string('icon', 50)->nullable();  // ex: fas fa-language

            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('order')->default(0);

            $table->timestamps();

            // se tiver tabela tenants:
            // $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_categories');
    }
};
