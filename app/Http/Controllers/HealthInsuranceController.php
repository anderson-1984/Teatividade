<?php

namespace App\Http\Controllers;

use App\Models\HealthInsurance;
use Illuminate\Http\Request;

class HealthInsuranceController extends Controller
{
    /**
     * Retorna todos os planos ativos para o select2
     */
    public function getAll($tenant)
    {
        $insurances = HealthInsurance::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($insurances);
    }

    /**
     * Criar novo plano via AJAX (modal)
     */
    public function store(Request $request, $tenant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:health_insurances,name,NULL,id,tenant_id,' . auth()->user()->tenant_id,
        ], [
            'name.required' => 'O nome do plano de saúde é obrigatório.',
            'name.max' => 'O nome do plano de saúde não pode ter mais de 255 caracteres.',
            'name.unique' => 'Já existe um plano de saúde com este nome. Escolha outro nome.',
        ]);

        $insurance = HealthInsurance::create([
            'name' => $validated['name'],
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'insurance' => $insurance,
            'message' => 'Plano de saúde adicionado com sucesso!'
        ]);
    }

    /**
     * Listagem de planos de saúde (para gerenciamento)
     */
    public function index($tenant)
    {
        $insurances = HealthInsurance::withCount('patients')
            ->orderBy('name')
            ->paginate(20);

        return view('tenant.health-insurances.index', compact('insurances'));
    }

    /**
     * Atualizar plano
     */
    public function update(Request $request, $tenant, HealthInsurance $planosSaude)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:health_insurances,name,' . $planosSaude->id . ',id,tenant_id,' . auth()->user()->tenant_id,
            'is_active' => 'nullable|in:0,1',
        ], [
            'name.required' => 'O nome do plano de saúde é obrigatório.',
            'name.max' => 'O nome do plano de saúde não pode ter mais de 255 caracteres.',
            'name.unique' => 'Já existe outro plano de saúde com este nome. Escolha um nome diferente.',
        ]);

        // Garante que is_active seja tratado como boolean
        $validated['is_active'] = $request->has('is_active') && $request->is_active == '1';

        $planosSaude->update($validated);

        return redirect()
            ->to(tenant_route('health-insurances.index'))
            ->with('success', 'Plano de saúde atualizado com sucesso!');
    }

    /**
     * Excluir plano (soft delete)
     */
    public function destroy($tenant, HealthInsurance $planosSaude)
    {
        $planosSaude->delete();

        return redirect()
            ->back()
            ->with('success', 'Plano de saúde excluído com sucesso!');
    }
}
