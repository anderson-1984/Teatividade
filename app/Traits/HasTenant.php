<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasTenant
{
    /**
     * Boot the trait
     */
    protected static function bootHasTenant()
    {
        // Ao criar um novo registro, adiciona automaticamente o tenant_id
        static::creating(function ($model) {
            if (!$model->tenant_id && tenant_id()) {
                $model->tenant_id = tenant_id();
            }
        });

        // Adiciona automaticamente o scope global para filtrar por tenant
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (tenant_id()) {
                $builder->where($builder->getQuery()->from . '.tenant_id', tenant_id());
            }
        });
    }

    /**
     * Relacionamento com o tenant
     */
    public function tenant()
    {
        return $this->belongsTo(\App\Models\Tenant::class);
    }

    /**
     * Scope para buscar sem filtro de tenant (usado com cuidado!)
     */
    public function scopeWithoutTenantScope($query)
    {
        return $query->withoutGlobalScope('tenant');
    }

    /**
     * Scope para buscar de um tenant específico
     */
    public function scopeForTenant($query, $tenantId)
    {
        return $query->withoutGlobalScope('tenant')->where('tenant_id', $tenantId);
    }
}
