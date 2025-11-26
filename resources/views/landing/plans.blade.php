@extends('layouts.landing')

@section('title', 'Planos e Preços - NeuroRastro')

@push('styles')
<style>
    .plans-hero {
        background: linear-gradient(135deg, #04a4b7 0%, #00BFA6 100%);
        color: white;
        padding: 4rem 0;
        text-align: center;
    }

    .plans-hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .plans-section {
        padding: 4rem 0;
        background: var(--light-bg);
    }

    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .plan-card {
        background: white;
        border-radius: 15px;
        padding: 2.5rem;
        text-align: center;
        transition: all 0.3s;
        border: 2px solid transparent;
        position: relative;
    }

    .plan-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .plan-card.highlighted {
        border-color: var(--primary);
        box-shadow: 0 10px 30px rgba(4, 164, 183, 0.2);
        transform: scale(1.05);
    }

    .plan-badge {
        background: var(--primary);
        color: white;
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        position: absolute;
        top: -15px;
        left: 50%;
        transform: translateX(-50%);
    }

    .plan-name {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 1rem;
    }

    .plan-price {
        font-size: 3rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .plan-period {
        color: var(--text-gray);
        margin-bottom: 2rem;
    }

    .plan-features {
        list-style: none;
        text-align: left;
        margin-bottom: 2rem;
    }

    .plan-features li {
        padding: 0.8rem 0;
        border-bottom: 1px solid var(--light-bg);
        color: var(--text-gray);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .plan-features li i {
        color: var(--primary);
    }

    .plan-button {
        width: 100%;
        padding: 1rem;
        background: var(--primary);
        color: white;
        border: none;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }

    .plan-button:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(4, 164, 183, 0.3);
    }

    .plan-card.highlighted .plan-button {
        background: var(--secondary);
    }

    .trial-notice {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        margin-top: 3rem;
        border: 2px dashed var(--primary);
    }

    .trial-notice h3 {
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .faq-section {
        background: white;
        padding: 4rem 0;
    }

    .faq-grid {
        display: grid;
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .faq-item {
        background: var(--light-bg);
        padding: 1.5rem;
        border-radius: 10px;
        border-left: 4px solid var(--primary);
    }

    .faq-question {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .faq-answer {
        color: var(--text-gray);
        line-height: 1.8;
    }
</style>
@endpush

@section('content')
<!-- Hero -->
<section class="plans-hero">
    <div class="container">
        <h1>Escolha o plano ideal para sua clínica</h1>
        <p>Todos os planos incluem 30 dias de teste gratuito. Sem cartão de crédito.</p>
    </div>
</section>

<!-- Plans -->
<section class="plans-section">
    <div class="container">
        <div class="plans-grid">
            @foreach($plans as $plan)
                <div class="plan-card {{ $plan['highlighted'] ? 'highlighted' : '' }}">
                    @if($plan['highlighted'])
                        <div class="plan-badge">MAIS POPULAR</div>
                    @endif

                    <h3 class="plan-name">{{ $plan['name'] }}</h3>
                    <div class="plan-price">{{ $plan['price'] }}</div>
                    <div class="plan-period">{{ $plan['period'] }}</div>

                    <ul class="plan-features">
                        @foreach($plan['features'] as $feature)
                            <li>
                                <i class="fas fa-check-circle"></i>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('register.form') }}" class="plan-button">
                        Começar Teste Gratuito
                    </a>
                </div>
            @endforeach
        </div>

        <div class="trial-notice">
            <h3>🎉 Experimente Grátis por 30 Dias</h3>
            <p>Teste todas as funcionalidades sem compromisso. Cancele quando quiser.</p>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="container">
        <h2 class="section-title">Perguntas Frequentes</h2>

        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-question">Como funciona o período de teste?</div>
                <div class="faq-answer">
                    Você tem 30 dias para testar todas as funcionalidades da plataforma gratuitamente, sem necessidade de cartão de crédito. Ao final do período, você pode escolher um dos nossos planos ou cancelar sem custos.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Posso mudar de plano depois?</div>
                <div class="faq-answer">
                    Sim! Você pode fazer upgrade ou downgrade do seu plano a qualquer momento. As alterações são aplicadas imediatamente e o valor é ajustado proporcionalmente.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Meus dados estão seguros?</div>
                <div class="faq-answer">
                    Absolutamente. Utilizamos criptografia de ponta a ponta, servidores seguros e somos 100% conformes com a LGPD. Seus dados e os dados dos seus pacientes estão completamente protegidos.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Posso adicionar mais profissionais depois?</div>
                <div class="faq-answer">
                    Sim! Você pode adicionar mais profissionais à sua clínica a qualquer momento. Caso ultrapasse o limite do seu plano atual, basta fazer upgrade para um plano superior.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Como funciona o suporte?</div>
                <div class="faq-answer">
                    Oferecemos suporte via email em todos os planos. Planos Profissional e Enterprise têm suporte prioritário e, no caso do Enterprise, disponibilizamos um gerente de conta dedicado.
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Posso cancelar a qualquer momento?</div>
                <div class="faq-answer">
                    Sim, você pode cancelar sua assinatura a qualquer momento, sem multas ou taxas de cancelamento. Seu acesso permanecerá ativo até o final do período pago.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section style="background: linear-gradient(135deg, #04a4b7 0%, #00BFA6 100%); color: white; text-align: center; padding: 4rem 0;">
    <div class="container">
        <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Ainda tem dúvidas?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Entre em contato conosco. Estamos aqui para ajudar!</p>
        <a href="{{ route('contact') }}" style="background: white; color: var(--primary); padding: 1rem 2.5rem; border-radius: 50px; font-weight: 600; text-decoration: none; display: inline-block;">
            Falar com Especialista
        </a>
    </div>
</section>
@endsection
