<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pegar o subdomain da URL
        $host = $request->getHost();
        $subdomain = $this->getSubdomain($host);

        // Se não tiver subdomain, redireciona para a landing page
        if (!$subdomain) {
            return redirect()->route('home');
        }

        // Buscar tenant pelo subdomain
        $tenant = Tenant::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();

        // Se tenant não existir ou estiver inativo, retorna 404
        if (!$tenant) {
            abort(404, 'Clínica não encontrada');
        }

        // Verificar se ainda está no trial e se expirou
        if ($tenant->plan === 'trial' && $tenant->trial_ends_at && now()->gt($tenant->trial_ends_at)) {
            return response()->view('errors.trial-expired', ['tenant' => $tenant], 403);
        }

        // Armazenar tenant globalmente
        app()->instance('tenant', $tenant);
        config(['app.current_tenant' => $tenant->id]);

        return $next($request);
    }

    /**
     * Extrai o subdomain do host
     */
    private function getSubdomain(string $host): ?string
    {
        // Remove www se existir
        $host = str_replace('www.', '', $host);

        // Separa por pontos
        $parts = explode('.', $host);

        // Se tiver apenas 1 parte (localhost), não tem subdomain
        if (count($parts) === 1) {
            return null;
        }

        // Se tiver 2 partes
        if (count($parts) === 2) {
            // tenant.localhost ou tenant.test
            if (in_array($parts[1], ['localhost', 'test'])) {
                return $parts[0];
            }
            return null;
        }

        // Se tiver 3+ partes (tenant.neurorastro.test ou tenant.dominio.com)
        // Retorna o primeiro elemento (subdomain)
        return $parts[0];
    }
}
