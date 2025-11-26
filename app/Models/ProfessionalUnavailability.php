<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfessionalUnavailability extends Model
{
    protected $fillable = [
        'user_id',
        'tenant_id',
        'type',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'title',
        'notes',
        'auto_cancel_sessions',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'auto_cancel_sessions' => 'boolean',
    ];

    /**
     * Relacionamento com o profissional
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

    /**
     * Retorna os tipos de indisponibilidade
     */
    public static function types(): array
    {
        return [
            'vacation' => 'Férias',
            'sick_leave' => 'Licença Médica',
            'personal' => 'Pessoal',
            'training' => 'Treinamento',
            'block' => 'Bloqueio de Agenda',
            'other' => 'Outro',
        ];
    }

    /**
     * Retorna o label do tipo
     */
    public function getTypeLabelAttribute(): string
    {
        return self::types()[$this->type] ?? 'Não especificado';
    }

    /**
     * Verifica se é indisponibilidade de dia inteiro
     */
    public function getIsAllDayAttribute(): bool
    {
        return is_null($this->start_time) && is_null($this->end_time);
    }

    /**
     * Scope para filtrar por profissional
     */
    public function scopeForProfessional($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope para filtrar por período
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($q2) use ($startDate, $endDate) {
                  $q2->where('start_date', '<=', $startDate)
                     ->where('end_date', '>=', $endDate);
              });
        });
    }

    /**
     * Scope para filtrar apenas futuras
     */
    public function scopeFuture($query)
    {
        return $query->where('end_date', '>=', now()->toDateString());
    }

    /**
     * Scope para filtrar apenas passadas
     */
    public function scopePast($query)
    {
        return $query->where('end_date', '<', now()->toDateString());
    }

    /**
     * Scope para filtrar por tipo
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}
