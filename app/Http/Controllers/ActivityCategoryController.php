<?php

namespace App\Http\Controllers;

use App\Models\ActivityCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ActivityCategoryController extends Controller
{
    /**
     * Lista categorias de atividades.
     */
    public function index($tenant)
    {
        $tenantModel = function_exists('tenant') ? tenant() : null;
        $tenantId    = $tenantModel?->id ?? 1; // ajusta depois se precisar

        $categories = ActivityCategory::where('tenant_id', $tenantId)
            ->orderBy('order')
            ->get();

        return view('tenant.activities.categories.index', compact('categories'));
    }

    /**
     * Formulário de criação.
     */
    public function create($tenant)
    {
        return view('tenant.activities.categories.create');
    }

    /**
     * Salvar nova categoria.
     */
    public function store(Request $request, $tenant)
    {
        $tenantModel = function_exists('tenant') ? tenant() : null;
        $tenantId    = $tenantModel?->id ?? 1;

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'color'      => 'nullable|string|max:20',
            'icon'       => 'nullable|string|max:50',
            'is_default' => 'nullable|boolean',
        ], [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.max' => 'O nome da categoria não pode ter mais de 255 caracteres.',
        ]);

        $maxOrder = ActivityCategory::where('tenant_id', $tenantId)->max('order') ?? 0;

        $category = ActivityCategory::create([
            'tenant_id'  => $tenantId,
            'name'       => $validated['name'],
            'slug'       => Str::slug($validated['name']),
            'color'      => $validated['color'] ?? '#04a4b7',
            'icon'       => $validated['icon'] ?? 'fas fa-tag',
            'is_default' => $request->has('is_default') && $request->is_default == '1',
            'order'      => $maxOrder + 1,
        ]);

        // Se for requisição AJAX, retorna JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'category' => $category,
                'message' => 'Categoria criada com sucesso!'
            ]);
        }

        return redirect()
            ->to(tenant_route('activities.categories.index'))
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Formulário de edição.
     */
    public function edit($tenant, ActivityCategory $categoria)
    {
        $category = $categoria;

        return view('tenant.activities.categories.edit', compact('category'));
    }

    /**
     * Atualizar categoria.
     */
    public function update(Request $request, $tenant, ActivityCategory $categoria)
    {
        $category = $categoria;

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'color'      => 'nullable|string|max:20',
            'icon'       => 'nullable|string|max:50',
            'is_default' => 'nullable|boolean',
        ], [
            'name.required' => 'O nome da categoria é obrigatório.',
            'name.max' => 'O nome da categoria não pode ter mais de 255 caracteres.',
        ]);

        $category->update([
            'name'       => $validated['name'],
            'slug'       => Str::slug($validated['name']),
            'color'      => $validated['color'] ?? $category->color,
            'icon'       => $validated['icon'] ?? $category->icon,
            'is_default' => $request->has('is_default') && $request->is_default == '1',
        ]);

        // Se for requisição AJAX, retorna JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'category' => $category->fresh(),
                'message' => 'Categoria atualizada com sucesso!'
            ]);
        }

        return redirect()
            ->to(tenant_route('activities.categories.index'))
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remover categoria.
     */
    public function destroy($tenant, ActivityCategory $categoria)
    {
        $category = $categoria;
        $category->delete();

        return redirect()
            ->to(tenant_route('activities.categories.index'))
            ->with('success', 'Categoria excluída com sucesso!');
    }
}
