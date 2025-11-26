<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityCategory;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request, $tenant)
    {
        // filtros básicos
        $categoryId   = $request->get('category_id');
        $skillArea    = $request->get('skill_area');
        $difficulty   = $request->get('difficulty_level');
        $status       = $request->get('status', 'published');

        $query = Activity::with('category')
            // depois você amarra isso ao tenant real
            ->where('tenant_id', 1);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($skillArea) {
            $query->where('skill_area', $skillArea);
        }

        if ($difficulty) {
            $query->where('difficulty_level', $difficulty);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $activities = $query
            ->orderBy('title')
            ->paginate(12)
            ->withQueryString();

        $categories = ActivityCategory::where('tenant_id', 1)
            ->orderBy('order')
            ->get();

        return view('tenant.activities.index', compact('activities', 'categories', 'categoryId', 'skillArea', 'difficulty', 'status'));
    }

    public function create($tenant)
    {
        // depois montamos o form bonitão com steps
        $categories = ActivityCategory::where('tenant_id', 1)->orderBy('order')->get();

        return view('tenant.activities.create', compact('categories'));
    }

    public function store(Request $request, $tenant)
    {
        $validated = $request->validate([
            'title'                      => 'required|string|max:255',
            'short_goal'                 => 'nullable|string|max:255',
            'description'                => 'nullable|string',
            'category_id'                => 'required|exists:activity_categories,id',
            'skill_area'                 => 'nullable|in:comunicacao,social,motora_fina,motora_grossa,academica,autocuidado,comportamento',
            'difficulty_level'           => 'required|in:facil,medio,dificil',
            'age_min'                    => 'nullable|integer|min:0|max:100',
            'age_max'                    => 'nullable|integer|min:0|max:100',
            'setting'                    => 'nullable|in:casa,escola,clinica,comunidade',
            'materials'                  => 'nullable|string',
            'instructions_therapist'     => 'nullable|string',
            'instructions_family'        => 'nullable|string',
            'reinforcement_tips'         => 'nullable|string',
            'measurement_type'           => 'nullable|in:marcacao_simples,tentativas,frequencia,duracao',
            'mastery_criteria'           => 'nullable|string',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
            'status'                     => 'required|in:draft,published,archived',
        ], [
            'title.required'          => 'O título da atividade é obrigatório.',
            'category_id.required'    => 'Selecione uma categoria.',
            'category_id.exists'      => 'A categoria selecionada não existe.',
            'difficulty_level.required' => 'Selecione o nível de dificuldade.',
        ]);

        $validated['tenant_id'] = auth()->user()->tenant_id ?? 1;
        $validated['created_by'] = auth()->id();

        Activity::create($validated);

        return redirect()
            ->to(tenant_route('activities.index'))
            ->with('success', 'Atividade criada com sucesso!');
    }

    public function edit($tenant, Activity $activity)
    {
        $categories = ActivityCategory::where('tenant_id', 1)->orderBy('order')->get();

        return view('tenant.activities.edit', compact('activity', 'categories'));
    }

    public function update(Request $request, $tenant, Activity $activity)
    {
        $validated = $request->validate([
            'title'                      => 'required|string|max:255',
            'short_goal'                 => 'nullable|string|max:255',
            'description'                => 'nullable|string',
            'category_id'                => 'required|exists:activity_categories,id',
            'skill_area'                 => 'nullable|in:comunicacao,social,motora_fina,motora_grossa,academica,autocuidado,comportamento',
            'difficulty_level'           => 'required|in:facil,medio,dificil',
            'age_min'                    => 'nullable|integer|min:0|max:100',
            'age_max'                    => 'nullable|integer|min:0|max:100',
            'setting'                    => 'nullable|in:casa,escola,clinica,comunidade',
            'materials'                  => 'nullable|string',
            'instructions_therapist'     => 'nullable|string',
            'instructions_family'        => 'nullable|string',
            'reinforcement_tips'         => 'nullable|string',
            'measurement_type'           => 'nullable|in:marcacao_simples,tentativas,frequencia,duracao',
            'mastery_criteria'           => 'nullable|string',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
            'status'                     => 'required|in:draft,published,archived',
        ], [
            'title.required'          => 'O título da atividade é obrigatório.',
            'category_id.required'    => 'Selecione uma categoria.',
            'category_id.exists'      => 'A categoria selecionada não existe.',
            'difficulty_level.required' => 'Selecione o nível de dificuldade.',
        ]);

        $activity->update($validated);

        return redirect()
            ->to(tenant_route('activities.index'))
            ->with('success', 'Atividade atualizada com sucesso!');
    }

    public function destroy($tenant, Activity $activity)
    {
        $activity->delete();

        return redirect()
            ->back()
            ->with('success', 'Atividade excluída com sucesso!');
    }
}
