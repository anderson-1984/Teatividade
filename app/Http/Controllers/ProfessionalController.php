<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProfessionalSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfessionalController extends Controller
{
    /**
     * Display a listing of professionals
     */
    public function index()
    {
        // Apenas admin pode listar todos os profissionais
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem gerenciar profissionais.');
        }

        $professionals = User::where('tenant_id', tenant_id())
            ->orderBy('name')
            ->paginate(20);

        return view('tenant.professionals.index', compact('professionals'));
    }

    /**
     * Show the form for creating a new professional
     */
    public function create()
    {
        // Apenas admin pode criar profissionais
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem criar profissionais.');
        }

        return view('tenant.professionals.create');
    }

    /**
     * Store a newly created professional
     */
    public function store(Request $request)
    {
        // Apenas admin pode criar profissionais
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Acesso negado. Apenas administradores podem criar profissionais.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->where('tenant_id', tenant_id())
            ],
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,coordinator,professional,receptionist',
            'professional_type' => 'nullable|in:psychologist,speech_therapist,occupational_therapist,aba_therapist,other',
            'registration_number' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'is_active' => 'boolean',

            // Professional settings
            'default_session_duration' => 'nullable|integer|min:15|max:480',
            'session_interval' => 'nullable|integer|min:0|max:60',
            'max_daily_sessions' => 'nullable|integer|min:1|max:50',
            'allows_online' => 'boolean',
            'allows_home_visit' => 'boolean',
        ]);

        // Create professional (User)
        $professional = User::create([
            'tenant_id' => tenant_id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'professional_type' => $validated['professional_type'] ?? null,
            'registration_number' => $validated['registration_number'] ?? null,
            'color' => $validated['color'] ?? '#04a4b7',
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Create professional settings
        ProfessionalSetting::create([
            'user_id' => $professional->id,
            'tenant_id' => tenant_id(),
            'default_session_duration' => $validated['default_session_duration'] ?? 60,
            'session_interval' => $validated['session_interval'] ?? 0,
            'max_daily_sessions' => $validated['max_daily_sessions'] ?? null,
            'allows_online' => $validated['allows_online'] ?? true,
            'allows_home_visit' => $validated['allows_home_visit'] ?? false,
        ]);

        return redirect()
            ->to(tenant_route('professionals.index'))
            ->with('success', 'Profissional cadastrado com sucesso!');
    }

    /**
     * Display the specified professional
     */
    public function show($tenant, User $professional)
    {
        // Admin vê qualquer profissional, profissional vê apenas ele mesmo
        if (!auth()->user()->isAdmin() && auth()->user()->id !== $professional->id) {
            abort(403, 'Acesso negado. Você só pode ver seu próprio perfil.');
        }

        $professional->load('professionalSettings');

        return view('tenant.professionals.show', compact('professional'));
    }

    /**
     * Show the form for editing the professional
     */
    public function edit($tenant, User $professional)
    {
        // Admin edita qualquer profissional, profissional edita apenas ele mesmo
        if (!auth()->user()->isAdmin() && auth()->user()->id !== $professional->id) {
            abort(403, 'Acesso negado. Você só pode editar seu próprio perfil.');
        }

        $professional->load('professionalSettings');

        return view('tenant.professionals.edit', compact('professional'));
    }

    /**
     * Update the specified professional
     */
    public function update(Request $request, $tenant, User $professional)
    {
        // Admin atualiza qualquer profissional, profissional atualiza apenas ele mesmo
        if (!auth()->user()->isAdmin() && auth()->user()->id !== $professional->id) {
            abort(403, 'Acesso negado. Você só pode atualizar seu próprio perfil.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->where('tenant_id', tenant_id())->ignore($professional->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:admin,coordinator,professional,receptionist',
            'professional_type' => 'nullable|in:psychologist,speech_therapist,occupational_therapist,aba_therapist,other',
            'registration_number' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'is_active' => 'boolean',

            // Professional settings
            'default_session_duration' => 'nullable|integer|min:15|max:480',
            'session_interval' => 'nullable|integer|min:0|max:60',
            'max_daily_sessions' => 'nullable|integer|min:1|max:50',
            'allows_online' => 'boolean',
            'allows_home_visit' => 'boolean',
        ]);

        // Update professional
        $professional->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'professional_type' => $validated['professional_type'] ?? null,
            'registration_number' => $validated['registration_number'] ?? null,
            'color' => $validated['color'] ?? '#04a4b7',
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        // Update password if provided
        if (!empty($validated['password'])) {
            $professional->update([
                'password' => Hash::make($validated['password'])
            ]);
        }

        // Update or create professional settings
        ProfessionalSetting::updateOrCreate(
            [
                'user_id' => $professional->id,
                'tenant_id' => tenant_id()
            ],
            [
                'default_session_duration' => $validated['default_session_duration'] ?? 60,
                'session_interval' => $validated['session_interval'] ?? 0,
                'max_daily_sessions' => $validated['max_daily_sessions'] ?? null,
                'allows_online' => $validated['allows_online'] ?? true,
                'allows_home_visit' => $validated['allows_home_visit'] ?? false,
            ]
        );

        return redirect()
            ->to(tenant_route('professionals.show', $professional))
            ->with('success', 'Profissional atualizado com sucesso!');
    }

    /**
     * Remove the specified professional
     */
    public function destroy($tenant, User $professional)
    {
        // Verificar se tem sessões agendadas futuras
        $futureSessionsCount = $professional->sessions()
            ->where('scheduled_at', '>', now())
            ->where('status', 'scheduled')
            ->count();

        if ($futureSessionsCount > 0) {
            return back()->with('error', 'Não é possível excluir este profissional pois ele possui sessões agendadas.');
        }

        $professional->delete();

        return redirect()
            ->to(tenant_route('professionals.index'))
            ->with('success', 'Profissional excluído com sucesso!');
    }
}
