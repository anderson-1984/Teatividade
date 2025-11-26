<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfessionalSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfessionalScheduleController extends Controller
{
    /**
     * Exibe os horários de um profissional
     */
    public function index($tenant, User $professional)
    {
        // Verificar se o profissional pertence ao tenant
        if ($professional->tenant_id != tenant_id()) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão de acesso
        if (!$user->canAccessProfessional($professional->id)) {
            abort(403, 'Você não tem permissão para acessar este profissional.');
        }

        $schedules = $professional->schedules()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy('day_of_week');

        $daysOfWeek = ProfessionalSchedule::daysOfWeek();

        return view('tenant.professionals.schedules.index', compact('professional', 'schedules', 'daysOfWeek'));
    }

    /**
     * Formulário para criar horário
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

        // Apenas admin ou o próprio profissional podem gerenciar horários
        // Atendentes com permissão específica também podem
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $daysOfWeek = ProfessionalSchedule::daysOfWeek();

        return view('tenant.professionals.schedules.create', compact('professional', 'daysOfWeek'));
    }

    /**
     * Salva novo horário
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
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_active' => 'boolean',
        ]);

        // Verificar se já existe horário conflitante
        $conflict = ProfessionalSchedule::where('user_id', $professional->id)
            ->where('tenant_id', tenant_id())
            ->where('day_of_week', $validated['day_of_week'])
            ->where('is_active', true)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                          ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withInput()
                ->with('error', 'Já existe um horário conflitante neste período.');
        }

        ProfessionalSchedule::create([
            'user_id' => $professional->id,
            'tenant_id' => tenant_id(),
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return redirect()->to(tenant_route('professionals.schedules.index', $professional))
            ->with('success', 'Horário adicionado com sucesso!');
    }

    /**
     * Formulário para editar horário
     */
    public function edit($tenant, User $professional, ProfessionalSchedule $schedule)
    {
        if ($professional->tenant_id != tenant_id() || $schedule->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $daysOfWeek = ProfessionalSchedule::daysOfWeek();

        return view('tenant.professionals.schedules.edit', compact('professional', 'schedule', 'daysOfWeek'));
    }

    /**
     * Atualiza horário
     */
    public function update(Request $request, $tenant, User $professional, ProfessionalSchedule $schedule)
    {
        if ($professional->tenant_id != tenant_id() || $schedule->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'is_active' => 'boolean',
        ]);

        // Verificar conflitos (excluindo o próprio registro)
        $conflict = ProfessionalSchedule::where('user_id', $professional->id)
            ->where('tenant_id', tenant_id())
            ->where('day_of_week', $validated['day_of_week'])
            ->where('is_active', true)
            ->where('id', '!=', $schedule->id)
            ->where(function ($query) use ($validated) {
                $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                    ->orWhere(function ($q) use ($validated) {
                        $q->where('start_time', '<=', $validated['start_time'])
                          ->where('end_time', '>=', $validated['end_time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()->withInput()
                ->with('error', 'Já existe um horário conflitante neste período.');
        }

        $schedule->update([
            'day_of_week' => $validated['day_of_week'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'is_active' => $validated['is_active'] ?? $schedule->is_active,
        ]);

        return redirect()->to(tenant_route('professionals.schedules.index', $professional))
            ->with('success', 'Horário atualizado com sucesso!');
    }

    /**
     * Remove horário
     */
    public function destroy($tenant, User $professional, ProfessionalSchedule $schedule)
    {
        if ($professional->tenant_id != tenant_id() || $schedule->user_id != $professional->id) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $schedule->delete();

        return redirect()->to(tenant_route('professionals.schedules.index', $professional))
            ->with('success', 'Horário removido com sucesso!');
    }

    /**
     * Salva configuração rápida de horários (todos os dias de uma vez)
     */
    public function bulkStore(Request $request, $tenant, User $professional)
    {
        if ($professional->tenant_id != tenant_id()) {
            abort(404);
        }

        $user = auth()->user();

        // Verificar permissão (mesma lógica do create)
        if (!$user->isAdmin() && $user->id != $professional->id) {
            if (!$user->isAttendant()) {
                abort(403, 'Você não tem permissão para gerenciar horários.');
            }

            $canManage = $user->assignedProfessionals()
                ->where('professional_id', $professional->id)
                ->wherePivot('can_manage_unavailability', true)
                ->exists();

            if (!$canManage) {
                abort(403, 'Você não tem permissão para gerenciar horários deste profissional.');
            }
        }

        $validated = $request->validate([
            'days' => 'required|array|min:1',
            'days.*' => 'integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['days'] as $day) {
                // Verificar conflito
                $conflict = ProfessionalSchedule::where('user_id', $professional->id)
                    ->where('tenant_id', tenant_id())
                    ->where('day_of_week', $day)
                    ->where('is_active', true)
                    ->where(function ($query) use ($validated) {
                        $query->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                            ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']])
                            ->orWhere(function ($q) use ($validated) {
                                $q->where('start_time', '<=', $validated['start_time'])
                                  ->where('end_time', '>=', $validated['end_time']);
                            });
                    })
                    ->exists();

                if (!$conflict) {
                    ProfessionalSchedule::create([
                        'user_id' => $professional->id,
                        'tenant_id' => tenant_id(),
                        'day_of_week' => $day,
                        'start_time' => $validated['start_time'],
                        'end_time' => $validated['end_time'],
                        'is_active' => true,
                    ]);
                }
            }

            DB::commit();

            return redirect()->to(tenant_route('professionals.schedules.index', $professional))
                ->with('success', 'Horários configurados com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao configurar horários: ' . $e->getMessage());
        }
    }

    /**
     * Visão geral de horários de todos os profissionais
     */
    public function overview($tenant)
    {
        $user = auth()->user();

        $query = User::where('tenant_id', tenant_id())
            ->whereIn('role', ['therapist', 'professional'])
            ->where('is_active', true);

        // Role-based filtering
        if ($user->isProfessional()) {
            $query->where('id', $user->id);
        } elseif ($user->isAttendant()) {
            $assignedProfessionalIds = $user->assignedProfessionals()
                ->wherePivot('can_view_schedule', true)
                ->pluck('professional_id')
                ->toArray();
            $query->whereIn('id', $assignedProfessionalIds);
        }

        $professionals = $query->with(['schedules' => function($query) {
                $query->where('is_active', true)
                      ->orderBy('day_of_week')
                      ->orderBy('start_time');
            }])
            ->orderBy('name')
            ->get();

        $daysOfWeek = ProfessionalSchedule::daysOfWeek();

        return view('tenant.schedules.overview', compact('professionals', 'daysOfWeek'));
    }

    /**
     * API: Retorna horários de trabalho para um dia específico (usado no mini calendário)
     */
    public function apiGetSchedules(Request $request)
    {
        $user = auth()->user();
        $date = $request->date ?? now()->format('Y-m-d');

        // Calcular dia da semana (0 = Domingo, 6 = Sábado)
        $dayOfWeek = date('w', strtotime($date));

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

        // Buscar horários de trabalho para o dia da semana
        $schedules = ProfessionalSchedule::where('tenant_id', tenant_id())
            ->whereIn('user_id', $professionalIds)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->with('professional:id,name,color')
            ->orderBy('start_time')
            ->get();

        // Formatar para o JavaScript
        $result = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'professional_id' => $schedule->user_id,
                'professional_name' => $schedule->professional->name ?? 'N/A',
                'day_of_week' => $schedule->day_of_week,
                'start_time' => $schedule->start_time,
                'end_time' => $schedule->end_time,
            ];
        });

        return response()->json($result);
    }
}
