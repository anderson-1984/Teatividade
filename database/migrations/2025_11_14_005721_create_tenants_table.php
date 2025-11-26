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
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome da clínica
            $table->string('slug')->unique(); // URL slug (clinica-sp)
            $table->string('subdomain')->unique(); // Subdomain (clinica-sp.neurorastro.com)
            $table->string('email')->unique(); // Email de contato da clínica
            $table->string('phone')->nullable();
            $table->string('cnpj')->nullable();
            $table->text('address')->nullable();

            // Plano e assinatura
            $table->string('plan')->default('trial'); // trial, basic, professional, enterprise
            $table->timestamp('trial_ends_at')->nullable();
            $table->boolean('is_active')->default(true);

            // Configurações
            $table->json('settings')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
