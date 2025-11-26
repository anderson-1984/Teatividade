<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant; // Certifique-se de ter este model

class LoginController extends Controller
{
    /**
     * Exibe o formulário de login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Processa o login
     */
    public function login(Request $request)
    {
        // Validação
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'O email é obrigatório.',
            'email.email' => 'Por favor, insira um email válido.',
            'password.required' => 'A senha é obrigatória.',
        ]);

        $remember = $request->has('remember');

        // PASSO 1: Primeiro, encontrar o usuário pelo email para identificar o tenant
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
            ])->onlyInput('email');
        }

        // PASSO 2: Verificar se a senha está correta
        if (!Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'As credenciais fornecidas não correspondem aos nossos registros.',
            ])->onlyInput('email');
        }

        // PASSO 3: Obter o tenant do usuário
        $tenant = $user->tenant;

        if (!$tenant) {
            return back()->withErrors([
                'email' => 'Não foi possível identificar seu tenant. Entre em contato com o suporte.',
            ])->onlyInput('email');
        }

        // PASSO 4: Se estamos na URL principal, precisamos configurar o contexto do tenant
        // Isso depende do package de tenancy que você está usando

        // Se você usa stancl/tenancy, descomente e ajuste:
        // tenancy()->initialize($tenant);

        // Ou se usa outro sistema, configure aqui conforme necessário

        // PASSO 5: Agora sim fazer o login
        Auth::login($user, $remember);
        $request->session()->regenerate();

        // PASSO 6: Redirecionar para o subdomínio do tenant
        $protocol = $request->secure() ? 'https://' : 'http://';
        $baseDomain = env('TENANT_DOMAIN', 'localhost');
        $port = '';

        // Se estiver em desenvolvimento local, incluir a porta
        if (env('APP_ENV') === 'local' && $request->getPort() != 80 && $request->getPort() != 443) {
            $port = ':' . $request->getPort();
        }

        $redirectUrl = $protocol . $tenant->subdomain . '.' . $baseDomain . $port;

        // Retornar uma página que faz o redirect via JavaScript
        return response()->view('auth.redirect', ['url' => $redirectUrl]);
    }

    /**
     * Faz logout do usuário
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logout realizado com sucesso!');
    }
}
