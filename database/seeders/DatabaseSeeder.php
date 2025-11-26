<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Usuário inicial: PODE deixar para o fluxo de registro do sistema.
        // Se quiser criar manualmente depois, melhor ainda, já que precisa de tenant_id.

        $this->call([
            ActivityCategorySeeder::class,
            ActivitySeeder::class,
        ]);
    }
}
