<?php

namespace Database\Seeders;

use App\Models\ActivityCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ActivityCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Comunicação',      'fas fa-comments'],
            ['Habilidades Sociais', 'fas fa-user-friends'],
            ['Motricidade Fina', 'fas fa-hand-paper'],
            ['Motricidade Grossa', 'fas fa-running'],
            ['Acadêmica',        'fas fa-book'],
            ['Autocuidado',      'fas fa-soap'],
            ['Comportamento',    'fas fa-brain'],
        ];

        foreach ($categories as $index => [$name, $icon]) {
            ActivityCategory::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'tenant_id'  => 1, // por enquanto fixa, depois ligamos ao tenant/logado
                    'name'       => $name,
                    'icon'       => $icon,
                    'color'      => '#04a4b7',
                    'is_default' => true,
                    'order'      => $index + 1,
                ]
            );
        }
    }
}
