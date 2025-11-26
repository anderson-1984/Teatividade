<?php

if (!function_exists('tenant')) {
    /**
     * Retorna o tenant atual
     *
     * @return \App\Models\Tenant|null
     */
    function tenant()
    {
        return app('tenant');
    }
}

if (!function_exists('tenant_id')) {
    /**
     * Retorna o ID do tenant atual
     *
     * @return int|null
     */
    function tenant_id()
    {
        $tenant = tenant();
        return $tenant ? $tenant->id : null;
    }
}

if (!function_exists('tenant_route')) {
    /**
     * Gera uma URL de rota com o parâmetro tenant automaticamente
     *
     * @param string $name Nome da rota
     * @param mixed $parameters Parâmetros adicionais
     * @param bool $absolute Se deve gerar URL absoluta
     * @return string
     */
    function tenant_route($name, $parameters = [], $absolute = true)
    {
        $tenant = tenant();

        if (!$tenant) {
            return route($name, $parameters, $absolute);
        }

        // O tenant vem do DOMÍNIO, não da URI
        // Então precisamos adicionar o tenant como parâmetro de DOMÍNIO
        $routeParams = ['tenant' => $tenant->subdomain];

        // Adicionar os outros parâmetros
        if (!empty($parameters)) {
            if (is_array($parameters)) {
                // Se já é array, fazer merge
                $routeParams = array_merge($routeParams, $parameters);
            } else {
                // Se é um valor único (ID, modelo, etc)
                $routeParams[] = $parameters;
            }
        }

        return route($name, $routeParams, $absolute);
    }
}
