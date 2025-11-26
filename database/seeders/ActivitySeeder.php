<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\ActivityStep;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $category = ActivityCategory::first(); // qualquer uma, só pra exemplo

        if (! $category) {
            return;
        }

        $activity = Activity::create([
            'tenant_id'   => 1,
            'category_id' => $category->id,
            'created_by'  => null,

            'title'       => 'Contato Visual com Nome',
            'short_goal'  => 'Aumentar contato visual ao ser chamado pelo nome',
            'description' => 'Atividade estruturada para aumentar o contato visual em ambiente calmo.',

            'skill_area'      => 'comunicacao',
            'difficulty_level'=> 'facil',
            'age_min'         => 3,
            'age_max'         => 8,
            'setting'         => 'clinica',

            'materials'            => 'Brinquedos preferidos, reforçadores simples (adesivos, elogios).',
            'instructions_therapist' =>
                'Chamar o nome da criança em tom calmo, aguardar resposta, reforçar sempre que houver contato visual.',
            'instructions_family' =>
                'Repetir a atividade em casa em momentos tranquilos, evitando excesso de estímulos.',
            'reinforcement_tips' =>
                'Usar elogios imediatos, sorriso e, quando possível, brinquedo preferido após algumas respostas.',

            'measurement_type' => 'tentativas',
            'mastery_criteria' => '80% de acertos em 3 sessões consecutivas.',
            'estimated_duration_minutes' => 10,

            'status'   => 'published',
            'is_global'=> false,
        ]);

        ActivityStep::insert([
            [
                'activity_id' => $activity->id,
                'step_number' => 1,
                'description' => 'Posicionar-se à frente da criança, em ambiente com poucos estímulos.',
                'prompt_type' => 'nenhum',
                'notes'       => null,
            ],
            [
                'activity_id' => $activity->id,
                'step_number' => 2,
                'description' => 'Chamar o nome da criança e aguardar 3 segundos.',
                'prompt_type' => 'verbal',
                'notes'       => 'Se não responder, repetir com apoio gestual.',
            ],
            [
                'activity_id' => $activity->id,
                'step_number' => 3,
                'description' => 'Reforçar sempre que houver contato visual (elogio, sorriso, pequeno reforço).',
                'prompt_type' => 'nenhum',
                'notes'       => null,
            ],
        ]);
    }
}
