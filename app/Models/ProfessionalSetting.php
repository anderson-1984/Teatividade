<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessionalSetting extends Model
{
    protected $fillable = [
        'user_id',
        'tenant_id',
        'default_session_duration',
        'session_interval',
        'max_daily_sessions',
        'preferred_rooms',
        'allows_online',
        'allows_home_visit',
    ];

    protected $casts = [
        'preferred_rooms' => 'array',
        'allows_online' => 'boolean',
        'allows_home_visit' => 'boolean',
        'default_session_duration' => 'integer',
        'session_interval' => 'integer',
        'max_daily_sessions' => 'integer',
    ];

    /**
     * Relacionamento com o profissional (User)
     */
    public function professional(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relacionamento com o tenant
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
