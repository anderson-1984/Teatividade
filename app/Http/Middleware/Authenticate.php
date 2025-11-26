<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {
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
        }

        return null;
    }
}
