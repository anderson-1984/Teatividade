<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'TeAtividade')</title>

        <style>
            :root {
                --primary: #04a4b7;
                --primary-dark: #038a9a;
                --secondary: #00BFA6;
                --dark: #2E2E3A;
                --light-bg: #F7F9FB;
                --text-gray: #6c757d;
                --text-dark: #333;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
                color: var(--text-dark);
                background: #F7F9FB;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1rem;
            }

            .auth-container {
                width: 100%;
                max-width: 480px;
                max-height: 95vh;
                overflow-y: auto;
            }

            .auth-container.wide {
                max-width: 900px;
            }

            .auth-header {
                text-align: center;
                margin-bottom: 1rem;
            }

            .auth-logo {
                font-size: 2rem;
                font-weight: 700;
                color: var(--primary);
                text-decoration: none;
                display: inline-block;
                margin-bottom: 0.5rem;
            }

            .auth-card {
                background: white;
                border-radius: 12px;
                padding: 1.2rem 1.8rem;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            }

            .auth-card h1 {
                color: var(--primary);
                font-size: 1.4rem;
                margin-bottom: 0.2rem;
                text-align: center;
            }

            .auth-card .subtitle {
                color: var(--text-gray);
                text-align: center;
                margin-bottom: 1.2rem;
                font-size: 0.85rem;
            }

            .form-group {
                margin-bottom: 0.8rem;
            }

            .form-label {
                display: block;
                margin-bottom: 0.3rem;
                font-weight: 500;
                color: var(--text-dark);
                font-size: 0.9rem;
            }

            .form-label .required {
                color: #dc3545;
            }

            .form-control {
                width: 100%;
                padding: 0.5rem 0.8rem;
                border: 1px solid #ddd;
                border-radius: 8px;
                font-size: 0.9rem;
                transition: all 0.3s;
            }

            .form-control:focus {
                outline: none;
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(4, 164, 183, 0.1);
            }

            .form-control.is-invalid {
                border-color: #dc3545;
            }

            .invalid-feedback {
                color: #dc3545;
                font-size: 0.875rem;
                margin-top: 0.25rem;
                display: block;
            }

            .form-text {
                font-size: 0.8rem;
                color: var(--text-gray);
                margin-top: 0.2rem;
                display: block;
            }

            .checkbox-group {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 1rem;
            }

            .checkbox-group input[type="checkbox"] {
                width: 16px;
                height: 16px;
                cursor: pointer;
            }

            .checkbox-group label {
                cursor: pointer;
                margin: 0;
                font-size: 0.9rem;
            }

            .btn {
                width: 100%;
                padding: 0.7rem;
                border: none;
                border-radius: 8px;
                font-size: 0.95rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s;
            }

            .btn-primary {
                background: var(--primary);
                color: white;
            }

            .btn-primary:hover {
                background: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(4, 164, 183, 0.3);
            }

            .auth-footer {
                text-align: center;
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid #eee;
            }

            .auth-footer p {
                color: var(--text-gray);
                margin-bottom: 0.2rem;
                font-size: 0.85rem;
            }

            .auth-footer a {
                color: var(--primary);
                text-decoration: none;
                font-weight: 600;
                font-size: 0.85rem;
            }

            .auth-footer a:hover {
                text-decoration: underline;
            }

            .alert {
                padding: 0.6rem;
                border-radius: 8px;
                margin-bottom: 0.8rem;
                font-size: 0.85rem;
            }

            .alert-success {
                background: #d4edda;
                color: #155724;
                border: 1px solid #c3e6cb;
            }

            .alert-error {
                background: #f8d7da;
                color: #721c24;
                border: 1px solid #f5c6cb;
            }

            .alert ul {
                margin: 0;
                padding-left: 1.5rem;
            }

            .back-link {
                text-align: center;
                margin-top: 1rem;
            }

            .back-link a {
                color: var(--primary);
                text-decoration: none;
                font-size: 0.85rem;
            }

            .back-link a:hover {
                text-decoration: underline;
                color: var(--primary-dark);
            }

            hr {
                margin: 1.5rem 0;
                border: none;
                border-top: 1px solid #eee;
            }

            .form-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }

            .form-col-full {
                grid-column: 1 / -1;
            }

            .section-divider {
                grid-column: 1 / -1;
                margin: 1rem 0;
                padding: 0.5rem 0;
                border-bottom: 2px solid #eee;
                font-weight: 600;
                color: var(--primary);
                font-size: 1rem;
            }

            @media (max-width: 768px) {
                .form-row {
                    grid-template-columns: 1fr;
                }

                .auth-container.wide {
                    max-width: 480px;
                }

                .auth-container {
                    max-height: 95vh;
                    overflow-y: auto;
                    background-color: #ffffff !important;
                }
            }

            @media (min-width: 769px) {
                .auth-container {
                    max-height: none;
                    overflow-y: visible;
                }
            }

            @media (max-width: 600px) {
                .auth-card {
                    padding: 1.2rem 1rem;
                }

                .auth-card h1 {
                    font-size: 1.2rem;
                }
            }

            /* Esconder scrollbar mas manter funcionalidade */
            .auth-container::-webkit-scrollbar {
                width: 5px;
            }

            .auth-container::-webkit-scrollbar-track {
                background: transparent;
            }

            .auth-container::-webkit-scrollbar-thumb {
                background: rgba(4, 164, 183, 0.3);
                border-radius: 10px;
            }

            .auth-container::-webkit-scrollbar-thumb:hover {
                background: rgba(4, 164, 183, 0.5);
            }
        </style>

        @stack('styles')
    </head>

    <body>
        <div class="auth-container">
            <div class="auth-header">
                <a href="{{ route('home') }}" class="auth-logo" style="display: inline-block;">
                    <img src="{{ asset('images/logo.png') }}" alt="TeAtividade - Atividades para pessoas com TEA"
                        style="height: 50px; display: block;">
                </a>
            </div>

            <div class="auth-card">
                @yield('content')
            </div>

            <div class="back-link">
                <a href="{{ route('home') }}">← Voltar para o site</a>
            </div>
        </div>
    </body>

</html>
