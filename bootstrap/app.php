<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'tenant' => \App\Http\Middleware\TenantMiddleware::class,
        ]);

        // Adicionar TenantMiddleware ANTES do SubstituteBindings
        // para que o tenant esteja disponível durante o Route Model Binding
        $middleware->priority([
            \Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \App\Http\Middleware\TenantMiddleware::class, // ANTES do SubstituteBindings
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // Redirecionar usuários não autenticados para o login
        $middleware->redirectGuestsTo(function ($request) {
            // Se está em um subdomínio (tenant), redireciona para o login do domínio principal
            $host = $request->getHost();
            $parts = explode('.', $host);

            // Verificar se é um subdomínio tenant
            $isTenantSubdomain = false;

            // Para .localhost: se tem 2 partes (centro-aba.localhost), é subdomínio
            if (count($parts) === 2 && end($parts) === 'localhost') {
                $isTenantSubdomain = true;
            }
            // Para .teatividade.com.br: se tem 4 partes, é subdomínio
            elseif (count($parts) >= 4) {
                $isTenantSubdomain = true;
            }

            if ($isTenantSubdomain) {
                // Redirecionar para o login no domínio principal
                $protocol = $request->secure() ? 'https://' : 'http://';
                $baseDomain = env('TENANT_DOMAIN', 'localhost');

                if ($baseDomain === 'localhost') {
                    return $protocol . 'localhost/login';
                } else {
                    return $protocol . 'teatividade.com.br/login';
                }
            }

            return route('login');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
