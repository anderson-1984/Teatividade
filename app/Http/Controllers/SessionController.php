<?php

namespace App\Http\Controllers;

use App\Models\TreatmentSession;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{
    /**
     * Display the calendar view
     */
    public function index(Request $request)
    {
        return view('tenant.sessions.index');
    }

    /**
     * Display the history view
     */
    public function history(Request $request)
    {
        $user = auth()->user();

        $query = TreatmentSession::with(['patient', 'professional'])
            ->orderBy('scheduled_at', 'desc');

        // Role-based filtering
        if ($user->isProfessional()) {
            // Profissional vê apenas suas próprias sessões
            $query->where('user_id', $user->id);
        } elseif ($user->isAttendant()) {
            // Atendente vê apenas sessões dos profissionais vinculados
            $assignedProfessionalIds = $user->assignedProfessionals()->pluck('professional_id')->toArray();
            $query->whereIn('user_id', $assignedProfessionalIds);
        }
        // Admin vê tudo (sem filtro adicional)

        // Filters
        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        if ($request->filled('professional_id')) {
            $query->where('user_id', $request->professional_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_start')) {
            $query->whereDate('scheduled_at', '>=', $request->date_start);
        }

        if ($request->filled('date_end')) {
            $query->whereDate('scheduled_at', '<=', $request->date_end);
        }

        $sessions = $query->paginate(20);
        $patients = Patient::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        // Filtrar profissionais baseado no papel do usuário
        $professionalsQuery = User::where('tenant_id', tenant_id())
            ->where('is_active', true);

        if ($user->isProfessional()) {
            $professionalsQuery->where('id', $user->id);
        } elseif ($user->isAttendant()) {
            $assignedProfessionalIds = $user->assignedProfessionals()->pluck('professional_id')->toArray();
            $professionalsQuery->whereIn('id', $assignedProfessionalIds);
        }

        $professionals = $professionalsQuery->orderBy('name')->get(['id', 'name']);

        return view('tenant.sessions.history', compact('sessions', 'patients', 'professionals'));
    }

    /**
     * Show the form for creating a new session
     */
    public function create(Request $request)
    {
        $user = auth()->user();

        $patients = Patient::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        // Filtrar profissionais baseado no papel do usuário
        $professionalsQuery = User::where('tenant_id', tenant_id())
            ->where('is_active', true);

        if ($user->isProfessional()) {
            $professionalsQuery->where('id', $user->id);
        } elseif ($user->isAttendant()) {
            $assignedProfessionalIds = $user->assignedProfessionals()
                ->wherePivot('can_create_sessions', true)
                ->pluck('professional_id')
                ->toArray();
            $professionalsQuery->whereIn('id', $assignedProfessionalIds);
        }

        $professionals = $professionalsQuery->orderBy('name')->get(['id', 'name']);

        // Pre-fill if parameters are provided
        $selectedPatient = $request->patient_id;
        $selectedDate = $request->date;
        $selectedTime = $request->time;

        return view('tenant.sessions.create', compact(
            'patients',
            'professionals',
            'selectedPatient',
            'selectedDate',
            'selectedTime'
        ));
    }

    /**
     * Store a newly created session
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'user_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date',
            'duration' => 'nullable|integer|min:1|max:480',
            'type' => 'nullable|in:presencial,online,domiciliar',
            'objectives' => 'nullable|string',
            'activities' => 'nullable|string',
        ]);

        $user = auth()->user();

        // Verificar permissão para criar sessão para este profissional
        if (!$user->canAccessProfessional($validated['user_id'])) {
            return back()
                ->withInput()
                ->with('error', 'Você não tem permissão para criar sessões para este profissional.');
        }

        // Verificar permissão específica de criação (para atendentes)
        if ($user->isAttendant()) {
            $canCreate = $user->assignedProfessionals()
                ->where('professional_id', $validated['user_id'])
                ->wherePivot('can_create_sessions', true)
                ->exists();

            if (!$canCreate) {
                return back()
                    ->withInput()
                    ->with('error', 'Você não tem permissão para criar sessões para este profissional.');
            }
        }

        $session = TreatmentSession::create($validated);

        if (!$session || !$session->id) {
            return back()
                ->withInput()
                ->with('error', 'Erro ao criar sessão. Por favor, tente novamente.');
        }

        return redirect()
            ->to(tenant_route('sessions.show', $session))
            ->with('success', 'Sessão agendada com sucesso!');
    }

    /**
     * Display the specified session
     */
    public function show($tenant, TreatmentSession $session)
    {
        $session->load(['patient', 'professional']);

        // Se for requisição AJAX, retornar JSON
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json($session);
        }

        return view('tenant.sessions.show', compact('session'));
    }

    /**
     * Show the form for editing the session
     */
    public function edit($tenant, TreatmentSession $session)
    {
        $user = auth()->user();

        // Verificar permissão para acessar esta sessão
        if (!$user->canAccessProfessional($session->user_id)) {
            abort(403, 'Você não tem permissão para acessar esta sessão.');
        }

        // Verificar permissão específica de edição (para atendentes)
        if ($user->isAttendant()) {
            $canEdit = $user->assignedProfessionals()
                ->where('professional_id', $session->user_id)
                ->wherePivot('can_edit_sessions', true)
                ->exists();

            if (!$canEdit) {
                return redirect()
                    ->to(tenant_route('sessions.show', $session))
                    ->with('error', 'Você não tem permissão para editar esta sessão.');
            }
        }

        if (!$session->canEdit()) {
            return redirect()
                ->to(tenant_route('sessions.show', $session))
                ->with('error', 'Esta sessão não pode ser editada.');
        }

        $patients = Patient::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);

        // Filtrar profissionais baseado no papel do usuário
        $professionalsQuery = User::where('tenant_id', tenant_id())
            ->where('is_active', true);

        if ($user->isProfessional()) {
            $professionalsQuery->where('id', $user->id);
        } elseif ($user->isAttendant()) {
            $assignedProfessionalIds = $user->assignedProfessionals()
                ->wherePivot('can_edit_sessions', true)
                ->pluck('professional_id')
                ->toArray();
            $professionalsQuery->whereIn('id', $assignedProfessionalIds);
        }

        $professionals = $professionalsQuery->orderBy('name')->get(['id', 'name']);

        return view('tenant.sessions.edit', compact('session', 'patients', 'professionals'));
    }

    /**
     * Update the specified session
     */
    public function update(Request $request, $tenant, TreatmentSession $session)
    {
        if (!$session->canEdit()) {
            return redirect()
                ->to(tenant_route('sessions.show', $session))
                ->with('error', 'Esta sessão não pode ser editada.');
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'user_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date',
            'duration' => 'nullable|integer|min:1|max:480',
            'type' => 'nullable|in:presencial,online,domiciliar',
            'objectives' => 'nullable|string',
            'activities' => 'nullable|string',
            'observations' => 'nullable|string',
            'next_session_plan' => 'nullable|string',
        ]);

        $session->update($validated);

        return redirect()
            ->to(tenant_route('sessions.show', $session))
            ->with('success', 'Sessão atualizada com sucesso!');
    }

    /**
     * Remove the specified session
     */
    public function destroy($tenant, TreatmentSession $session)
    {
        if (!$session->canCancel()) {
            return back()->with('error', 'Esta sessão não pode ser excluída.');
        }

        $session->delete();

        return redirect()
            ->to(tenant_route('sessions.index'))
            ->with('success', 'Sessão excluída com sucesso!');
    }

    /**
     * Start a session
     */
    public function start($tenant, TreatmentSession $session)
    {
        if (!$session->canStart()) {
            return back()->with('error', 'Esta sessão não pode ser iniciada.');
        }

        $session->markAsStarted();

        return back()->with('success', 'Sessão iniciada!');
    }

    /**
     * Complete a session
     */
    public function complete(Request $request, $tenant, TreatmentSession $session)
    {
        if (!$session->canComplete()) {
            return back()->with('error', 'Esta sessão não pode ser concluída.');
        }

        $validated = $request->validate([
            'ended_at' => 'nullable|date',
            'observations' => 'nullable|string',
            'next_session_plan' => 'nullable|string',
        ]);

        if (isset($validated['ended_at'])) {
            $session->ended_at = $validated['ended_at'];
        }

        if (isset($validated['observations'])) {
            $session->observations = $validated['observations'];
        }

        if (isset($validated['next_session_plan'])) {
            $session->next_session_plan = $validated['next_session_plan'];
        }

        $session->markAsCompleted();

        return redirect()
            ->to(tenant_route('sessions.show', $session))
            ->with('success', 'Sessão concluída com sucesso!');
    }

    /**
     * Cancel a session
     */
    public function cancel(Request $request, $tenant, TreatmentSession $session)
    {
        if (!$session->canCancel()) {
            return back()->with('error', 'Esta sessão não pode ser cancelada.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $session->cancel($validated['cancellation_reason']);

        return redirect()
            ->to(tenant_route('sessions.show', $session))
            ->with('success', 'Sessão cancelada.');
    }

    /**
     * Mark session as no show
     */
    public function noShow($tenant, TreatmentSession $session)
    {
        $session->markAsNoShow();

        return back()->with('success', 'Sessão marcada como falta.');
    }

    /**
     * API: Get events for FullCalendar
     */
    public function events(Request $request)
    {
        $user = auth()->user();
        $start = $request->start;
        $end = $request->end;

        $query = TreatmentSession::with(['patient', 'professional'])
            ->whereBetween('scheduled_at', [$start, $end]);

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

        $sessions = $query->get();

        $events = $sessions->map(function ($session) {
            $color = match($session->status) {
                'scheduled' => '#04a4b7',
                'completed' => '#28a745',
                'cancelled' => '#dc3545',
                'no_show' => '#ffc107',
                default => '#6c757d',
            };

            return [
                'id' => $session->id,
                'title' => $session->patient->name,
                'start' => $session->scheduled_at->toIso8601String(),
                'end' => $session->scheduled_at->copy()->addMinutes($session->duration ?? 60)->toIso8601String(),
                'backgroundColor' => $color,
                'borderColor' => $color,
                'extendedProps' => [
                    'patient_id' => $session->patient_id,
                    'patient_name' => $session->patient->name,
                    'professional_id' => $session->user_id,
                    'professional_name' => $session->professional->name,
                    'status' => $session->status,
                    'status_label' => $session->status_label,
                    'type' => $session->type,
                    'type_label' => $session->type_label,
                    'duration' => $session->duration,
                ],
            ];
        });

        return response()->json($events);
    }

    /**
     * API: Create event from calendar
     */
    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'user_id' => 'required|exists:users,id',
            'scheduled_at' => 'required|date',
            'duration' => 'nullable|integer|min:15|max:480',
            'type' => 'nullable|in:presencial,online,domiciliar',
        ]);

        $user = auth()->user();

        // Verificar permissão para criar sessão para este profissional
        if (!$user->canAccessProfessional($validated['user_id'])) {
            return response()->json(['error' => 'Você não tem permissão para criar sessões para este profissional.'], 403);
        }

        // Verificar permissão específica de criação (para atendentes)
        if ($user->isAttendant()) {
            $canCreate = $user->assignedProfessionals()
                ->where('professional_id', $validated['user_id'])
                ->wherePivot('can_create_sessions', true)
                ->exists();

            if (!$canCreate) {
                return response()->json(['error' => 'Você não tem permissão para criar sessões para este profissional.'], 403);
            }
        }

        $session = TreatmentSession::create($validated);
        $session->load(['patient', 'professional']);

        $color = '#04a4b7';

        return response()->json([
            'id' => $session->id,
            'title' => $session->patient->name,
            'start' => $session->scheduled_at->toIso8601String(),
            'end' => $session->scheduled_at->copy()->addMinutes($session->duration ?? 60)->toIso8601String(),
            'backgroundColor' => $color,
            'borderColor' => $color,
            'extendedProps' => [
                'patient_id' => $session->patient_id,
                'patient_name' => $session->patient->name,
                'professional_id' => $session->user_id,
                'professional_name' => $session->professional->name,
                'status' => $session->status,
                'status_label' => $session->status_label,
                'type' => $session->type,
                'type_label' => $session->type_label,
                'duration' => $session->duration,
            ],
        ], 201);
    }

    /**
     * API: Update event from calendar (drag & drop or resize)
     */
    public function updateEvent(Request $request, $tenant, TreatmentSession $session)
    {
        if (!$session->canEdit()) {
            return response()->json(['error' => 'Esta sessão não pode ser editada.'], 403);
        }

        $validated = $request->validate([
            'scheduled_at' => 'required|date',
            'duration' => 'nullable|integer|min:15|max:480',
        ]);

        $session->update($validated);

        return response()->json(['success' => true]);
    }

    /**
     * API: Delete event from calendar
     */
    public function destroyEvent($tenant, TreatmentSession $session)
    {
        if (!$session->canCancel()) {
            return response()->json(['error' => 'Esta sessão não pode ser excluída.'], 403);
        }

        $session->delete();

        return response()->json(['success' => true]);
    }
}
