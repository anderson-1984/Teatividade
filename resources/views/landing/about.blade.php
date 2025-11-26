@extends('layouts.landing')

@section('title', 'Sobre - NeuroRastro')

@section('content')
<section style="padding: 4rem 0; background: var(--light-bg);">
    <div class="container" style="max-width: 800px;">
        <h1 class="section-title">Sobre o NeuroRastro</h1>

        <div style="background: white; padding: 3rem; border-radius: 15px; margin-top: 2rem; line-height: 1.8;">
            <p style="font-size: 1.2rem; margin-bottom: 2rem;">
                O <strong>NeuroRastro</strong> nasceu da necessidade de profissionais da saúde mental de terem uma ferramenta completa e especializada para gerenciar suas clínicas.
            </p>

            <h3 style="color: var(--primary); margin: 2rem 0 1rem;">Nossa Missão</h3>
            <p>
                Facilitar o trabalho de psicólogos, terapeutas ocupacionais, fonoaudiólogos e profissionais ABA, oferecendo uma plataforma que realmente entende as necessidades específicas de cada especialidade.
            </p>

            <h3 style="color: var(--primary); margin: 2rem 0 1rem;">Por que escolher o NeuroRastro?</h3>
            <ul style="list-style: none; padding: 0;">
                <li style="padding: 0.5rem 0;"><i class="fas fa-check-circle" style="color: var(--primary);"></i> <strong>Especialização:</strong> Desenvolvido especificamente para clínicas de saúde mental</li>
                <li style="padding: 0.5rem 0;"><i class="fas fa-check-circle" style="color: var(--primary);"></i> <strong>Segurança:</strong> 100% conforme LGPD e normas de saúde</li>
                <li style="padding: 0.5rem 0;"><i class="fas fa-check-circle" style="color: var(--primary);"></i> <strong>Simplicidade:</strong> Interface intuitiva e fácil de usar</li>
                <li style="padding: 0.5rem 0;"><i class="fas fa-check-circle" style="color: var(--primary);"></i> <strong>Suporte:</strong> Equipe dedicada para ajudar sua clínica</li>
            </ul>

            <div style="background: var(--light-bg); padding: 2rem; border-radius: 10px; margin-top: 3rem; text-align: center;">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Pronto para conhecer?</h3>
                <a href="{{ route('register.form') }}" class="btn-primary-landing">Começar Teste Gratuito</a>
            </div>
        </div>
    </div>
</section>
@endsection
