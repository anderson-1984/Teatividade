<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('professions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Psicólogo, Terapeuta Ocupacional, Fonoaudiólogo, ABA
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Inserir profissões padrão
        DB::table('professions')->insert([
            ['name' => 'Psicólogo', 'slug' => 'psicologo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Psicopedagogo', 'slug' => 'psicopedagogo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Terapeuta Ocupacional', 'slug' => 'terapeuta-ocupacional', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Fonoaudiólogo', 'slug' => 'fonoaudiologo', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Profissional ABA', 'slug' => 'profissional-aba', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('professions');
    }
};
