<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>TeAtividade - Plataforma completa para clínicas de saúde mental</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            :root {
                --primary: #04a4b7;
                --primary-dark: #038a9a;
                --primary-light: #e6f7f9;
                --dark: #2E2E3A;
                --light-bg: #F7F9FB;
                --text-gray: #6c757d;
                --white: #ffffff;
                --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.08);
                --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
                --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                color: var(--dark);
                background-color: var(--light-bg);
                line-height: 1.6;
            }

            /* ===== NAVBAR ===== */
            nav {
                background: var(--white);
                box-shadow: var(--shadow-sm);
                position: sticky;
                top: 0;
                z-index: 1000;
            }

            .nav-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 1rem 20px;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .brand {
                display: flex;
                align-items: center;
                text-decoration: none;
                transition: transform 0.3s ease;
            }

            .brand:hover {
                transform: scale(1.05);
            }

            .brand img {
                height: 45px;
                width: auto;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 2rem;
            }

            .nav-links a {
                color: var(--dark);
                text-decoration: none;
                font-weight: 500;
                transition: color 0.3s ease;
                position: relative;
            }

            .nav-links a:not(.cta-btn):hover {
                color: var(--primary);
            }

            .nav-links a:not(.cta-btn)::after {
                content: '';
                position: absolute;
                width: 0;
                height: 2px;
                bottom: -5px;
                left: 50%;
                background-color: var(--primary);
                transition: all 0.3s ease;
                transform: translateX(-50%);
            }

            .nav-links a:not(.cta-btn):hover::after {
                width: 100%;
            }

            .cta-btn {
                background: var(--primary);
                color: var(--white);
                padding: 0.7rem 1.8rem;
                border-radius: 50px;
                text-decoration: none;
                font-weight: 600;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(4, 164, 183, 0.2);
            }

            .cta-btn:hover {
                background: var(--primary-dark);
                box-shadow: 0 6px 20px rgba(4, 164, 183, 0.3);
                transform: translateY(-2px);
            }

            .menu-toggle {
                display: none;
                background: none;
                border: none;
                font-size: 1.6rem;
                cursor: pointer;
                color: var(--primary);
            }

            @media (max-width: 900px) {
                .nav-links {
                    display: none;
                    flex-direction: column;
                    background: var(--white);
                    position: absolute;
                    top: 100%;
                    left: 0;
                    width: 100%;
                    padding: 1.5rem 0;
                    box-shadow: var(--shadow-md);
                }

                .nav-links.active {
                    display: flex;
                }

                .menu-toggle {
                    display: block;
                }

                .cta-btn {
                    margin-top: 0.8rem;
                }

                .nav-links a:not(.cta-btn)::after {
                    display: none;
                }
            }

            /* ===== HERO ===== */
            header.hero {
                background: linear-gradient(135deg, #04a4b7 0%, #038a9a 100%);
                color: var(--white);
                text-align: center;
                padding: 4rem 1.5rem;
                position: relative;
                overflow: hidden;
            }

            header.hero::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,138.7C960,139,1056,117,1152,117.3C1248,117,1344,139,1392,149.3L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
                background-size: cover;
                opacity: 0.3;
            }

            .hero-content {
                position: relative;
                z-index: 1;
                max-width: 900px;
                margin: 0 auto;
            }

            header.hero h1 {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1.2rem;
                line-height: 1.2;
            }

            header.hero p {
                font-size: 1.15rem;
                max-width: 700px;
                margin: 0 auto 2.5rem;
                opacity: 0.95;
                line-height: 1.7;
            }

            .hero-buttons {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 1.2rem;
            }

            .hero-buttons a {
                text-decoration: none;
                padding: 0.9rem 2rem;
                border-radius: 50px;
                font-weight: 600;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }

            .hero-buttons .primary {
                background: var(--white);
                color: var(--primary-dark);
                box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
            }

            .hero-buttons .primary:hover {
                transform: translateY(-3px);
                box-shadow: 0 6px 20px rgba(255, 255, 255, 0.3);
            }

            .hero-buttons .outline {
                border: 2px solid var(--white);
                color: var(--white);
                background: transparent;
            }

            .hero-buttons .outline:hover {
                background: var(--white);
                color: var(--primary-dark);
            }

            /* ===== SECTIONS ===== */
            section {
                padding: 4rem 20px;
                max-width: 1200px;
                margin: auto;
            }

            section h2 {
                font-size: 2.2rem;
                font-weight: 700;
                text-align: center;
                color: var(--primary-dark);
                margin-bottom: 0.8rem;
                position: relative;
                display: inline-block;
                left: 50%;
                transform: translateX(-50%);
            }

            section h2::after {
                content: '';
                position: absolute;
                bottom: -10px;
                left: 50%;
                transform: translateX(-50%);
                width: 60px;
                height: 4px;
                background: var(--primary);
                border-radius: 2px;
            }

            section>p {
                text-align: center;
                color: var(--text-gray);
                max-width: 800px;
                margin: 2rem auto 3rem;
                line-height: 1.8;
                font-size: 1.05rem;
            }

            .features-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
                margin-top: 3rem;
            }

            #indicacao .features-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            @media (max-width: 1100px) {
                #indicacao .features-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }

            .feature {
                background: var(--white);
                border-radius: 16px;
                padding: 2.5rem 2rem;
                box-shadow: var(--shadow-md);
                text-align: center;
                transition: all 0.3s ease;
                border: 2px solid transparent;
            }

            .feature:hover {
                transform: translateY(-8px);
                box-shadow: var(--shadow-lg);
                border-color: var(--primary-light);
            }

            .feature-icon {
                width: 70px;
                height: 70px;
                margin: 0 auto 1.5rem;
                background: var(--primary-light);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
                color: var(--primary);
            }

            .feature h3 {
                color: var(--primary-dark);
                margin-bottom: 1rem;
                font-size: 1.25rem;
            }

            .feature p {
                color: var(--text-gray);
                font-size: 0.98rem;
                line-height: 1.6;
            }

            /* ===== ALTERNATING SECTIONS ===== */
            section:nth-of-type(even) {
                background: var(--white);
            }

            /* ===== CTA SECTION ===== */
            .cta-section {
                background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                color: var(--white);
                text-align: center;
                padding: 4rem 2rem;
                border-radius: 20px;
                margin: 3rem auto;
                max-width: 1000px;
            }

            .cta-section h2 {
                color: var(--white);
                margin-bottom: 1rem;
            }

            .cta-section h2::after {
                background: var(--white);
            }

            .cta-section p {
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 2rem;
            }

            .cta-section .cta-btn {
                background: var(--white);
                color: var(--primary-dark);
            }

            .cta-section .cta-btn:hover {
                background: var(--light-bg);
            }

            /* ===== FOOTER ===== */
            footer {
                background: var(--dark);
                color: var(--white);
                padding: 3rem 0 1rem;
            }

            .footer-container {
                max-width: 1200px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 2.5rem;
                padding: 0 20px;
            }

            .footer-section h3 {
                color: var(--primary);
                margin-bottom: 1.2rem;
                font-size: 1.2rem;
            }

            .footer-section p {
                color: rgba(255, 255, 255, 0.8);
                line-height: 1.7;
            }

            .footer-container ul {
                list-style: none;
            }

            .footer-container ul li {
                margin-bottom: 0.8rem;
            }

            .footer-container a {
                color: rgba(255, 255, 255, 0.8);
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .footer-container a:hover {
                color: var(--primary);
            }

            .footer-bottom {
                text-align: center;
                margin-top: 2.5rem;
                padding-top: 2rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                color: rgba(255, 255, 255, 0.6);
                font-size: 0.9rem;
            }

            /* ===== RESPONSIVE ===== */
            @media (max-width: 768px) {
                header.hero h1 {
                    font-size: 2rem;
                }

                header.hero p {
                    font-size: 1rem;
                }

                section h2 {
                    font-size: 1.8rem;
                }

                .features-grid {
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }

                #indicacao .features-grid {
                    grid-template-columns: 1fr;
                }

                .brand img {
                    height: 38px;
                }
            }
        </style>
    </head>

    <body>

        <!-- ===== NAVBAR ===== -->
        <nav>
            <div class="nav-container">
                <a href="/" class="brand">
                    <img src="{{ asset('images/logo.png') }}" alt="TeAtividade Logo">
                </a>
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="nav-links" id="navLinks">
                    <a href="{{ route('home') }}">Início</a>
                    <a href="{{ route('plans') }}">Planos</a>
                    <a href="{{ route('about') }}">Sobre</a>
                    <a href="{{ route('contact') }}">Contato</a>
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register.form') }}" class="cta-btn">Criar Conta</a>
                </div>
            </div>
        </nav>

        <!-- ===== HERO ===== -->
        <header class="hero" id="inicio">
            <div class="hero-content">
                <h1>A plataforma completa para sua clínica de saúde mental</h1>
                <p>Gestão profissional para Psicólogos, Terapeutas Ocupacionais, Fonoaudiólogos e Profissionais ABA.
                    Transforme dados em insights valiosos.</p>
                <div class="hero-buttons">
                    <a href="{{ route('register.form') }}" class="primary">
                        <i class="fas fa-play-circle"></i>
                        Começar Teste Gratuito (30 dias)
                    </a>
                    <a href="{{ route('plans') }}" class="outline">
                        <i class="fas fa-th-large"></i>
                        Conhecer Planos
                    </a>
                </div>
            </div>
        </header>

        <!-- ===== SOBRE ===== -->
        <section id="sobre">
            <h2>Sobre o TeAtividade</h2>
            <p>Com um design intuitivo e fácil de usar, o TeAtividade foi pensado para simplificar o dia a dia de
                profissionais de saúde mental. A plataforma integra ciência e tecnologia para proporcionar um
                acompanhamento completo, preciso e dinâmico.</p>
            <p>Nosso sistema baseia-se em evidências científicas, com dashboards inteligentes e gráficos interativos que
                transformam dados clínicos em insights valiosos — tudo em tempo real e com total segurança.</p>
        </section>

        <!-- ===== BENEFÍCIOS ===== -->
        <section id="beneficios">
            <h2>Principais Benefícios</h2>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobilidade</h3>
                    <p>Acesse informações do paciente de qualquer lugar, com sincronização em tempo real.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-link"></i>
                    </div>
                    <h3>Conectividade</h3>
                    <p>Família e escola participam ativamente, registrando observações cotidianas e incidentes ABC.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h3>Ambiente Único</h3>
                    <p>Centralize registros de avaliações, programas e interações familiares em um só local.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Maior Poder de Decisão</h3>
                    <p>Agilidade na análise de dados com gráficos automáticos de desempenho após cada sessão.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-flag"></i>
                    </div>
                    <h3>100% Nacional</h3>
                    <p>Desenvolvido no Brasil, com suporte ágil e melhorias constantes voltadas ao mercado nacional.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3>Retorno Garantido</h3>
                    <p>Processos otimizados, relatórios automáticos e redução de tempo administrativo.</p>
                </div>
            </div>
        </section>

        <!-- ===== INDICAÇÃO ===== -->
        <section id="indicacao">
            <h2>Para quem é indicado</h2>
            <p>O TeAtividade foi criado para atender profissionais e instituições que desejam unir qualidade clínica e
                eficiência operacional:</p>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3>Psicólogos e Psicopedagogos</h3>
                    <p>Ferramentas completas para acompanhamento e evolução terapêutica.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h3>Terapeutas Ocupacionais</h3>
                    <p>Gestão eficiente de atividades e protocolos de desenvolvimento.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Fonoaudiólogos</h3>
                    <p>Registro detalhado de evoluções e protocolos fonoaudiológicos.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-puzzle-piece"></i>
                    </div>
                    <h3>Profissionais ABA</h3>
                    <p>Análise comportamental aplicada com gráficos e relatórios completos.</p>
                </div>
            </div>
        </section>

        <!-- ===== PLANOS ===== -->
        <section id="planos">
            <h2>Nossos Planos</h2>
            <p>Escolha o plano ideal para sua clínica e tenha acesso a todas as ferramentas que facilitam seu trabalho.
            </p>
            <div class="features-grid">
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Básico</h3>
                    <p>Ideal para pequenos consultórios. Inclui gráficos, relatórios e gestão de pacientes.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Profissional</h3>
                    <p>Para clínicas e equipes multiprofissionais. Com protocolos, planos terapêuticos e dashboards
                        completos.</p>
                </div>
                <div class="feature">
                    <div class="feature-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>Enterprise</h3>
                    <p>Para grandes instituições com múltiplas unidades, controle administrativo e integrações.</p>
                </div>
            </div>
        </section>

        <!-- ===== CTA SECTION ===== -->
        <div class="cta-section">
            <h2>Pronto para transformar sua clínica?</h2>
            <p>Comece seu teste gratuito de 30 dias agora mesmo, sem cartão de crédito.</p>
            <a href="{{ route('register.form') }}" class="cta-btn">
                <i class="fas fa-rocket"></i>
                Criar Minha Conta Grátis
            </a>
        </div>

        <!-- ===== FOOTER ===== -->
        <footer>
            <div class="footer-container">
                <div class="footer-section">
                    <h3>TeAtividade</h3>
                    <p>Gestão completa para clínicas de saúde mental com tecnologia e ciência.</p>
                </div>
                <div class="footer-section">
                    <h3>Links Rápidos</h3>
                    <ul>
                        <li><a href="#sobre">Sobre</a></li>
                        <li><a href="#beneficios">Benefícios</a></li>
                        <li><a href="#planos">Planos</a></li>
                        <li><a href="#contato">Contato</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contatos</h3>
                    <ul>
                        <li><a
                                href="/cdn-cgi/l/email-protection#7a1915140e1b0e153a0e1f1b0e130c131e1b1e1f54191517541808"><i
                                    class="fas fa-envelope"></i> <span class="__cf_email__"
                                    data-cfemail="c5a6aaabb1a4b1aa85b1a0a4b1acb3aca1a4a1a0eba6aaa8eba7b7">[email&#160;protected]</span></a>
                        </li>
                        <li><a href="#"><i class="fas fa-phone"></i> (11) 99999-9999</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Legal</h3>
                    <ul>
                        <li><a href="#">Termos de Uso</a></li>
                        <li><a href="#">Política de Privacidade</a></li>
                        <li><a href="#">LGPD</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; 2025 TeAtividade. Todos os direitos reservados.
            </div>
        </footer>

        <script>
            // Menu Toggle
            const menuToggle = document.getElementById('menuToggle');
            const navLinks = document.getElementById('navLinks');
            menuToggle.addEventListener('click', () => {
                navLinks.classList.toggle('active');
            });

            // Smooth Scroll
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        // Close mobile menu if open
                        navLinks.classList.remove('active');
                    }
                });
            });
        </script>

    </body>

</html>
