<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    /**
     * Página inicial (Home)
     */
    public function index()
    {
        return view('landing.index');
    }

    /**
     * Página de planos e preços
     */
    public function plans()
    {
        $plans = [
            [
                'name' => 'Básico',
                'price' => 'R$ 149',
                'period' => '/mês',
                'features' => [
                    'Até 3 profissionais',
                    'Até 50 pacientes',
                    '5GB de armazenamento',
                    'Prontuário eletrônico',
                    'Agendamento de sessões',
                    'Suporte por email',
                ],
                'highlighted' => false,
            ],
            [
                'name' => 'Profissional',
                'price' => 'R$ 299',
                'period' => '/mês',
                'features' => [
                    'Até 10 profissionais',
                    'Até 200 pacientes',
                    '20GB de armazenamento',
                    'Todos os recursos do Básico',
                    'Relatórios avançados',
                    'Assinatura digital',
                    'Suporte prioritário',
                ],
                'highlighted' => true,
            ],
            [
                'name' => 'Enterprise',
                'price' => 'R$ 599',
                'period' => '/mês',
                'features' => [
                    'Profissionais ilimitados',
                    'Pacientes ilimitados',
                    '100GB de armazenamento',
                    'Todos os recursos do Profissional',
                    'API completa',
                    'Customizações',
                    'Suporte 24/7',
                    'Gerente de conta dedicado',
                ],
                'highlighted' => false,
            ],
        ];

        return view('landing.plans', compact('plans'));
    }

    /**
     * Página sobre o sistema
     */
    public function about()
    {
        return view('landing.about');
    }

    /**
     * Página de contato
     */
    public function contact()
    {
        return view('landing.contact');
    }
}
