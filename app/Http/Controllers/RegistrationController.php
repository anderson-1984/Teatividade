<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tenant;
use App\Models\User;

class RegistrationController extends Controller
{
    /**
     * Exibe o formulário de registro
     */
    public function showForm()
    {
        return view('landing.register');
    }

    /**
     * Processa o registro
     */
    public function register(Request $request)
    {
        // Validação
        $validated = $request->validate([
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'clinic_subdomain' => 'required|string|max:50|regex:/^[a-z0-9-]+$/|unique:tenants,subdomain|min:3',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'admin_name.required' => 'O nome é obrigatório.',
            'admin_email.required' => 'O email é obrigatório.',
            'admin_email.unique' => 'Este email já está cadastrado.',
            'clinic_subdomain.required' => 'O link de acesso é obrigatório.',
            'clinic_subdomain.unique' => 'Este link já está em uso. Escolha outro.',
            'clinic_subdomain.regex' => 'O link deve conter apenas letras minúsculas, números e hífens.',
            'clinic_subdomain.min' => 'O link deve ter pelo menos 3 caracteres.',
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password.confirmed' => 'As senhas não coincidem.',
        ]);

        try {
            DB::beginTransaction();

            // Criar tenant (clínica) - usando nome do admin como nome da clínica inicialmente
            $tenant = Tenant::create([
                'name' => $validated['admin_name'] . ' - Clínica',
                'slug' => Str::slug($validated['clinic_subdomain']),
                'subdomain' => $validated['clinic_subdomain'],
                'email' => $validated['admin_email'],
                'phone' => null, // Pode ser preenchido depois
                'plan' => 'trial',
                'trial_ends_at' => now()->addDays(30),
                'is_active' => true,
            ]);

            // Criar usuário admin
            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $validated['admin_name'],
                'email' => $validated['admin_email'],
                'password' => Hash::make($validated['password']),
                'profession_id' => 1, // Padrão: Psicólogo - pode alterar depois no perfil
                'role' => 'admin',
                'is_active' => true,
            ]);

            DB::commit();

            // Fazer login automático
            Auth::login($user);

            // Gerar URL do subdomain
            $protocol = request()->secure() ? 'https://' : 'http://';
            $host = request()->getHost();
            $port = request()->getPort();

            // Detectar se está usando artisan serve ou XAMPP
            if (str_contains($host, 'localhost') && $port == 8000) {
                // php artisan serve
                $redirectUrl = $protocol . $tenant->subdomain . '.localhost:8000';
            } elseif (str_contains($host, '.test')) {
                // XAMPP com Virtual Host (.test)
                $baseDomain = preg_replace('/^[^.]+\./', '', $host);
                $redirectUrl = $protocol . $tenant->subdomain . '.' . $baseDomain;
            } elseif (str_contains($host, '.com.br')) {
                // XAMPP com Virtual Host (.com.br)
                $redirectUrl = $protocol . $tenant->subdomain . '.' . $host;
            } elseif (str_contains($host, 'localhost')) {
                // XAMPP sem Virtual Host (fallback)
                $redirectUrl = $protocol . $tenant->subdomain . '.localhost';
            } else {
                // Produção - domínios completos
                $redirectUrl = $protocol . $tenant->subdomain . '.' . $host;
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => $redirectUrl,
                    'tenant' => $tenant,
                    'user' => $user,
                ]);
            }

            return redirect($redirectUrl)->with('success', 'Conta criada com sucesso! Bem-vindo ao TeAtividade.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao criar conta: ' . $e->getMessage(),
                ], 500);
            }

            return back()->withErrors(['error' => 'Erro ao criar conta. Tente novamente.'])->withInput();
        }
    }

    /**
     * Verifica se subdomain está disponível (AJAX)
     */
    public function checkSubdomain(Request $request)
    {
        $subdomain = $request->input('subdomain');

        if (!$subdomain) {
            return response()->json(['available' => false]);
        }

        $exists = Tenant::where('subdomain', $subdomain)->exists();

        return response()->json([
            'available' => !$exists,
            'subdomain' => $subdomain,
        ]);
    }
}
