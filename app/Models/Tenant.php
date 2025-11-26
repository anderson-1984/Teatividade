<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Tenant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'subdomain',
        'email',
        'phone',
        'cnpj',
        'address',
        'plan',
        'trial_ends_at',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'trial_ends_at' => 'datetime',
        'settings' => 'array',
    ];

    /**
     * Gera slug automaticamente ao criar
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tenant) {
            if (empty($tenant->slug)) {
                $tenant->slug = Str::slug($tenant->name);
            }
            if (empty($tenant->subdomain)) {
                $tenant->subdomain = $tenant->slug;
            }
            if (empty($tenant->trial_ends_at)) {
                $tenant->trial_ends_at = now()->addDays(30);
            }
        });
    }

    /**
     * Relacionamento com usuários (profissionais)
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Relacionamento com pacientes
     */
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }

    /**
     * Relacionamento com responsáveis
     */
    public function guardians()
    {
        return $this->hasMany(Guardian::class);
    }

    /**
     * Verifica se o trial expirou
     */
    public function hasTrialExpired(): bool
    {
        return $this->plan === 'trial' && $this->trial_ends_at && now()->gt($this->trial_ends_at);
    }
}
