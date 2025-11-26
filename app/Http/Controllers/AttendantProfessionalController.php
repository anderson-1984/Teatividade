<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendantProfessionalController extends Controller
{
    /**
     * Lista todos os atendentes e seus vínculos
     */
    public function index($tenant)
    {
        // Apenas admin pode acessar
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado');
        }

        $attendants = User::where('tenant_id', tenant_id())
            ->where('role', 'receptionist')
            ->with('assignedProfessionals')
            ->orderBy('name')
            ->get();

        $professionals = User::where('tenant_id', tenant_id())
            ->where('role', 'therapist')
            ->orderBy('name')
            ->get();

        return view('tenant.attendants.index', compact('attendants', 'professionals'));
    }

    /**
     * Página para gerenciar vínculos de um atendente específico
     */
    public function edit($tenant, User $attendant)
    {
        // Apenas admin pode acessar
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado');
        }

        // Verificar se é realmente um atendente
        if ($attendant->role !== 'receptionist' || $attendant->tenant_id != tenant_id()) {
            abort(404);
        }

        $professionals = User::where('tenant_id', tenant_id())
            ->where('role', 'therapist')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        // Buscar vínculos existentes
        $assignedProfessionals = $attendant->assignedProfessionals()->get();

        return view('tenant.attendants.edit', compact('attendant', 'professionals', 'assignedProfessionals'));
    }

    /**
     * Atualiza os vínculos de um atendente
     */
    public function update(Request $request, $tenant, User $attendant)
    {
        // Apenas admin pode acessar
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado');
        }

        if ($attendant->role !== 'receptionist' || $attendant->tenant_id != tenant_id()) {
            abort(404);
        }

        $validated = $request->validate([
            'professionals' => 'nullable|array',
            'professionals.*' => 'exists:users,id',
            'permissions' => 'nullable|array',
        ]);

        DB::beginTransaction();
        try {
            // Remover todos os vínculos existentes
            $attendant->assignedProfessionals()->detach();

            // Adicionar novos vínculos
            if (!empty($validated['professionals'])) {
                foreach ($validated['professionals'] as $professionalId) {
                    $permissions = $validated['permissions'][$professionalId] ?? [];

                    $attendant->assignedProfessionals()->attach($professionalId, [
                        'tenant_id' => tenant_id(),
                        'can_view_schedule' => isset($permissions['can_view_schedule']),
                        'can_create_sessions' => isset($permissions['can_create_sessions']),
                        'can_edit_sessions' => isset($permissions['can_edit_sessions']),
                        'can_cancel_sessions' => isset($permissions['can_cancel_sessions']),
                        'can_manage_unavailability' => isset($permissions['can_manage_unavailability']),
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('attendants.index', ['tenant' => $tenant])
                ->with('success', 'Vínculos atualizados com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao atualizar vínculos: ' . $e->getMessage());
        }
    }
}
