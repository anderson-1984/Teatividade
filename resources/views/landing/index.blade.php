@extends('layouts.landing')

@section('title', 'NeuroRastro - Plataforma completa para clínicas de saúde mental')

@push('styles')
<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(135deg, #04a4b7 0%, #00BFA6 100%);
        color: white;
        padding: 6rem 0;
        text-align: center;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
    }

    .hero p {
        font-size: 1.3rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }

    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-hero {
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s;
        border: 2px solid white;
    }

    .btn-hero-primary {
        background: white;
        color: var(--primary);
    }

    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .btn-hero-secondary {
        background: transparent;
        color: white;
    }

    .btn-hero-secondary:hover {
        background: white;
        color: var(--primary);
    }

    /* Features Section */
    .features {
        background: white;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .feature-card {
        background: var(--light-bg);
        padding: 2rem;
        border-radius: 15px;
        text-align: center;
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary);
        box-shadow: 0 10px 30px rgba(4, 164, 183, 0.1);
    }

    .feature-icon {
        font-size: 3rem;
        color: var(--primary);
        margin-bottom: 1rem;
    }

    .feature-card h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
        color: var(--dark);
    }

    .feature-card p {
        color: var(--text-gray);
        line-height: 1.8;
    }

    /* Specialties Section */
    .specialties {
        background: var(--light-bg);
    }

    .specialties-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 3rem;
    }

    .specialty-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        border-left: 4px solid var(--primary);
        transition: all 0.3s;
    }

    .specialty-card:hover {
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transform: translateX(5px);
    }

    .specialty-card h4 {
        color: var(--primary);
        font-size: 1.3rem;
        margin-bottom: 0.5rem;
    }

    /* Testimonials */
    .testimonials {
        background: white;
    }

    .testimonials-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .testimonial-card {
        background: var(--light-bg);
        padding: 2rem;
        border-radius: 15px;
        position: relative;
    }

    .testimonial-quote {
        font-size: 3rem;
        color: var(--primary);
        opacity: 0.3;
        position: absolute;
        top: 10px;
        left: 20px;
    }

    .testimonial-text {
        font-style: italic;
        color: var(--text-gray);
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }

    .testimonial-author {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .testimonial-avatar {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .testimonial-info h4 {
        margin: 0;
        font-size: 1.1rem;
        color: var(--dark);
    }

    .testimonial-info p {
        margin: 0;
        color: var(--text-gray);
        font-size: 0.9rem;
    }

    /* CTA Section */
    .cta {
        background: linear-gradient(135deg, #04a4b7 0%, #00BFA6 100%);
        color: white;
        text-align: center;
        padding: 5rem 0;
    }

    .cta h2 {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .cta p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.95;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }

        .hero p {
            font-size: 1.1rem;
        }

        .section-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1>A plataforma completa para sua clínica de saúde mental</h1>
        <p>Gestão profissional para Psicólogos, Terapeutas Ocupacionais, Fonoaudiólogos e Profissionais ABA</p>
        <div class="hero-buttons">
            <a href="{{ route('register.form') }}" class="btn-hero btn-hero-primary">
                Começar Teste Gratuito (30 dias)
            </a>
            <a href="{{ route('plans') }}" class="btn-hero btn-hero-secondary">
                Conhecer Planos
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="container">
        <h2 class="section-title">Tudo que sua clínica precisa em um só lugar</h2>
        <p class="section-subtitle">Ferramentas profissionais para otimizar seu atendimento e gestão</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Gestão de Pacientes</h3>
                <p>Cadastro completo, histórico médico, diagnósticos e evolução terapêutica em um prontuário eletrônico seguro.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h3>Agendamento Inteligente</h3>
                <p>Agenda online com lembretes automáticos, controle de faltas e gestão de horários por profissional.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-medical"></i>
                </div>
                <h3>Prontuário Eletrônico</h3>
                <p>Registro de sessões, planos de tratamento, avaliações e evolução clínica conforme sua especialidade.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Relatórios & Analytics</h3>
                <p>Gráficos de evolução, relatórios automáticos, laudos personalizáveis e dashboards com métricas importantes.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h3>Segurança LGPD</h3>
                <p>Dados criptografados, auditoria completa de acessos e total conformidade com a Lei Geral de Proteção de Dados.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3>Controle Financeiro</h3>
                <p>Gestão de pagamentos, controle de inadimplência, relatórios financeiros e integração com meios de pagamento.</p>
            </div>
        </div>
    </div>
</section>

<!-- Specialties Section -->
<section class="specialties">
    <div class="container">
        <h2 class="section-title">Desenvolvido para sua especialidade</h2>
        <p class="section-subtitle">Recursos específicos para cada área de atuação</p>

        <div class="specialties-grid">
            <div class="specialty-card">
                <h4>Psicólogos & Psicopedagogos</h4>
                <p>Aplicação de testes psicológicos, registro de técnicas terapêuticas, planos individualizados e atendimento familiar.</p>
            </div>

            <div class="specialty-card">
                <h4>Terapeutas Ocupacionais</h4>
                <p>Avaliação de AVDs, registro de atividades motoras, planos de adaptação ambiental e evolução de habilidades funcionais.</p>
            </div>

            <div class="specialty-card">
                <h4>Fonoaudiólogos</h4>
                <p>Avaliação de linguagem, audiometria, protocolos de disfagia e registro detalhado de evolução vocal e auditiva.</p>
            </div>

            <div class="specialty-card">
                <h4>Profissionais ABA</h4>
                <p>Registro de comportamentos-alvo, coleta de dados ABC, gráficos de evolução comportamental e programas individualizados.</p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
    <div class="container">
        <h2 class="section-title">O que nossos clientes dizem</h2>
        <p class="section-subtitle">Conheça a experiência de quem já usa o NeuroRastro</p>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <p class="testimonial-text">
                    "O NeuroRastro revolucionou a forma como gerenciamos nossa clínica. A organização dos prontuários e a facilidade de acesso às informações dos pacientes melhoraram muito nosso atendimento."
                </p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">MC</div>
                    <div class="testimonial-info">
                        <h4>Dra. Maria Costa</h4>
                        <p>Psicóloga - Clínica Mente Sã</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <p class="testimonial-text">
                    "Como terapeuta ocupacional, preciso de ferramentas específicas para meu trabalho. O NeuroRastro oferece tudo que preciso para registrar AVDs e acompanhar a evolução dos meus pacientes."
                </p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">JS</div>
                    <div class="testimonial-info">
                        <h4>João Silva</h4>
                        <p>Terapeuta Ocupacional - TO Vida</p>
                    </div>
                </div>
            </div>

            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <p class="testimonial-text">
                    "A segurança dos dados e a conformidade com a LGPD eram nossa maior preocupação. O NeuroRastro nos deu total tranquilidade nesse aspecto, além de facilitar muito nosso dia a dia."
                </p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar">AP</div>
                    <div class="testimonial-info">
                        <h4>Ana Paula Rodrigues</h4>
                        <p>Fonoaudióloga - Centro AudiFono</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta">
    <div class="container">
        <h2>Pronto para transformar sua clínica?</h2>
        <p>Comece seu teste gratuito de 30 dias agora mesmo. Sem cartão de crédito.</p>
        <a href="{{ route('register.form') }}" class="btn-hero btn-hero-primary">
            Criar Minha Conta Grátis
        </a>
    </div>
</section>
@endsection
