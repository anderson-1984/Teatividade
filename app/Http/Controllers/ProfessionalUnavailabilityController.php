<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfessionalUnavailability;
use Illuminate\Http\Request;

class ProfessionalUnavailabilityController extends Controller
{
    /**
     * Lista indisponibilidades do profissional
     */
    public function index($tenant, User $professional)
    {
        if ($professional->tenant_id != tenant_id()) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão de acesso
        if (!$user->canAccessProfessional($professional->id)) {
            abort(403, 'Você não tem permissão para acessar este profissional.');
        }

        $unavailabilities = $professional->unavailabilities()
            ->orderBy('start_date', 'desc')
            ->paginate(15);

        $types = ProfessionalUnavailability::types();

        return view('tenant.professionals.unavailabilities.index', compact('professional', 'unavailabilities', 'types'));
    }

    /**
     * Formulário para criar indisponibilidade
     */
    public function create($tenant, User $professional)
    {
        if ($professional->tenant_id != tenant_id()) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão de acesso
        if (!$user->canAccessProfessional($professional->id)) {
            abort(403, 'Você não tem permissão para acessar este profissional.');
        }

        // Apenas admin ou o próprio profissional podem gerenciar indisponibilidades
        // Atendentes com permissão específica também podem
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades deste profissional.');
            }
        }

        $types = ProfessionalUnavailability::types();

        return view('tenant.professionals.unavailabilities.create', compact('professional', 'types'));
    }

    /**
     * Salva nova indisponibilidade
     */
    public function store(Request $request, $tenant, User $professional)
    {
        if ($professional->tenant_id != tenant_id()) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades deste profissional.');
            }
        }

        $validated = $request->validate([
            'type' => 'required|in:vacation,sick_leave,personal,training,block,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time|required_with:start_time',
            'title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'auto_cancel_sessions' => 'boolean',
        ]);

        ProfessionalUnavailability::create([
            'user_id' => $professional->id,
            'tenant_id' => tenant_id(),
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'title' => $validated['title'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'auto_cancel_sessions' => $validated['auto_cancel_sessions'] ?? false,
        ]);

        return redirect()->to(tenant_route('professionals.unavailabilities.index', $professional))
            ->with('success', 'Indisponibilidade registrada com sucesso!');
    }

    /**
     * Exibe detalhes da indisponibilidade
     */
    public function show($tenant, User $professional, ProfessionalUnavailability $unavailability)
    {
        if ($professional->tenant_id != tenant_id() || $unavailability->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão de acesso
        if (!$user->canAccessProfessional($professional->id)) {
            abort(403, 'Você não tem permissão para acessar este profissional.');
        }

        return view('tenant.professionals.unavailabilities.show', compact('professional', 'unavailability'));
    }

    /**
     * Formulário para editar indisponibilidade
     */
    public function edit($tenant, User $professional, ProfessionalUnavailability $unavailability)
    {
        if ($professional->tenant_id != tenant_id() || $unavailability->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades deste profissional.');
            }
        }

        $types = ProfessionalUnavailability::types();

        return view('tenant.professionals.unavailabilities.edit', compact('professional', 'unavailability', 'types'));
    }

    /**
     * Atualiza indisponibilidade
     */
    public function update(Request $request, $tenant, User $professional, ProfessionalUnavailability $unavailability)
    {
        if ($professional->tenant_id != tenant_id() || $unavailability->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades deste profissional.');
            }
        }

        $validated = $request->validate([
            'type' => 'required|in:vacation,sick_leave,personal,training,block,other',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time|required_with:start_time',
            'title' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'auto_cancel_sessions' => 'boolean',
        ]);

        $unavailability->update([
            'type' => $validated['type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'title' => $validated['title'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'auto_cancel_sessions' => $validated['auto_cancel_sessions'] ?? $unavailability->auto_cancel_sessions,
        ]);

        return redirect()->to(tenant_route('professionals.unavailabilities.index', $professional))
            ->with('success', 'Indisponibilidade atualizada com sucesso!');
    }

    /**
     * Remove indisponibilidade
     */
    public function destroy($tenant, User $professional, ProfessionalUnavailability $unavailability)
    {
        if ($professional->tenant_id != tenant_id() || $unavailability->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar indisponibilidades deste profissional.');
            }
        }

        $unavailability->delete();

        return redirect()->to(tenant_route('professionals.unavailabilities.index', $professional))
            ->with('success', 'Indisponibilidade removida com sucesso!');
    }

    /**
     * Visão geral de indisponibilidades de todos os profissionais
     */
    public function overview($tenant)
    {
        $user = auth()->user();

        $query = ProfessionalUnavailability::where('tenant_id', tenant_id())
            ->with('professional')
            ->future();

        // Role-based filtering
        if ($user->isProfessional()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isAttendant()) {
            $assignedProfessionalIds = $user->assignedProfessionals()
                ->wherePivot('can_view_schedule', true)
                ->pluck('professional_id')
                ->toArray();
            $query->whereIn('user_id', $assignedProfessionalIds);
        }

        $unavailabilities = $query->orderBy('start_date')->paginate(20);

        $types = ProfessionalUnavailability::types();

        return view('tenant.unavailabilities.overview', compact('unavailabilities', 'types'));
    }

    /**
     * API: Retorna indisponibilidades para um período (usado no mini calendário)
     */
    public function apiGetUnavailabilities(Request $request)
    {
        $user = auth()->user();
        $date = $request->date ?? now()->format('Y-m-d');

        // Buscar profissionais que o usuário pode ver
        $professionalIds = [];

        if ($user->isProfessional()) {
            $professionalIds = [$user->id];
        } elseif ($user->isAttendant()) {
            $professionalIds = $user->assignedProfessionals()
                ->wherePivot('can_view_schedule', true)
                ->pluck('professional_id')
                ->toArray();
        } else {
            // Admin vê todos os profissionais ativos
            $professionalIds = User::where('tenant_id', tenant_id())
                ->where('is_active', true)
                ->pluck('id')
                ->toArray();
        }

        // Se não há profissionais, retorna vazio
        if (empty($professionalIds)) {
            return response()->json([]);
        }

        // Buscar indisponibilidades para a data
        $unavailabilities = ProfessionalUnavailability::where('tenant_id', tenant_id())
            ->whereIn('user_id', $professionalIds)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->with('professional:id,name,color')
            ->get();

        // Formatar para o JavaScript
        $result = $unavailabilities->map(function ($unavailability) {
            return [
                'id' => $unavailability->id,
                'professional_id' => $unavailability->user_id,
                'professional_name' => $unavailability->professional->name ?? 'N/A',
                'professional_color' => $unavailability->professional->color ?? '#04a4b7',
                'type' => $unavailability->type,
                'type_label' => ProfessionalUnavailability::types()[$unavailability->type] ?? $unavailability->type,
                'reason' => $unavailability->notes,
                'start_time' => $unavailability->start_time,
                'end_time' => $unavailability->end_time,
                'all_day' => $unavailability->is_all_day,
            ];
        });

        return response()->json($result);
    }
}
