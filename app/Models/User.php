<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'tenant_id',
        'profession_id',
        'name',
        'email',
        'password',
        'role',
        'professional_type',
        'registration_number',
        'color',
        'phone',
        'bio',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Relacionamento com tenant
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Relacionamento com profissão
     */
    public function profession()
    {
        return $this->belongsTo(Profession::class);
    }

    /**
     * Relacionamento com pacientes (N para N)
     */
    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'professional_patient')
            ->withPivot('is_primary', 'is_active', 'started_at', 'ended_at')
            ->withTimestamps();
    }

    /**
     * Sessões do profissional
     */
    public function sessions()
    {
        return $this->hasMany(TreatmentSession::class);
    }

    /**
     * Configurações profissionais
     */
    public function professionalSettings()
    {
        return $this->hasOne(ProfessionalSetting::class);
    }

    /**
     * Horários de trabalho do profissional
     */
    public function schedules()
    {
        return $this->hasMany(ProfessionalSchedule::class);
    }

    /**
     * Indisponibilidades do profissional (férias, bloqueios, etc)
     */
    public function unavailabilities()
    {
        return $this->hasMany(ProfessionalUnavailability::class);
    }

    /**
     * Profissionais vinculados a este atendente
     */
    public function assignedProfessionals()
    {
        return $this->belongsToMany(User::class, 'attendant_professional', 'attendant_id', 'professional_id')
            ->withPivot(['can_view_schedule', 'can_create_sessions', 'can_edit_sessions', 'can_cancel_sessions', 'can_manage_unavailability'])
            ->withTimestamps();
    }

    /**
     * Atendentes vinculados a este profissional
     */
    public function assignedAttendants()
    {
        return $this->belongsToMany(User::class, 'attendant_professional', 'professional_id', 'attendant_id')
            ->withPivot(['can_view_schedule', 'can_create_sessions', 'can_edit_sessions', 'can_cancel_sessions', 'can_manage_unavailability'])
            ->withTimestamps();
    }

    /**
     * Verifica se é admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Verifica se é atendente/recepcionista
     */
    public function isAttendant(): bool
    {
        return $this->role === 'receptionist';
    }

    /**
     * Verifica se é profissional
     */
    public function isProfessional(): bool
    {
        return in_array($this->role, ['therapist', 'professional']);
    }

    /**
     * Verifica se o usuário pode acessar a agenda de um profissional específico
     */
    public function canAccessProfessional($professionalId): bool
    {
        // Admin pode acessar qualquer profissional
        if ($this->isAdmin()) {
            return true;
        }

        // Profissional pode acessar apenas a própria agenda
        if ($this->isProfessional()) {
            return $this->id == $professionalId;
        }

        // Atendente pode acessar profissionais vinculados
        if ($this->isAttendant()) {
            return $this->assignedProfessionals()->where('professional_id', $professionalId)->exists();
        }

        return false;
    }

    /**
     * Rótulos para tipos profissionais
     */
    public static function professionalTypes(): array
    {
        return [
            'psychologist' => 'Psicólogo(a)',
            'speech_therapist' => 'Fonoaudiólogo(a)',
            'occupational_therapist' => 'Terapeuta Ocupacional',
            'aba_therapist' => 'Terapeuta ABA',
            'other' => 'Outro',
        ];
    }

    /**
     * Rótulos para roles
     */
    public static function roles(): array
    {
        return [
            'admin' => 'Administrador',
            'coordinator' => 'Coordenador',
            'professional' => 'Profissional',
            'receptionist' => 'Recepcionista',
        ];
    }

    /**
     * Getter para tipo profissional formatado
     */
    public function getProfessionalTypeLabelAttribute(): string
    {
        return self::professionalTypes()[$this->professional_type] ?? 'Não especificado';
    }

    /**
     * Getter para role formatada
     */
    public function getRoleLabelAttribute(): string
    {
        return self::roles()[$this->role] ?? 'Não especificado';
    }
}
