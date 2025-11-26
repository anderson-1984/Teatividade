<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasTenant;

class Patient extends Model
{
    use SoftDeletes, HasTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'birth_date',
        'gender',
        'cpf',
        'health_insurance_id',
        'health_insurance_number',
        'diagnosis',
        'medications',
        'allergies',
        'medical_history',
        'is_active',
        'admission_date',
        'discharge_date',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'admission_date' => 'date',
        'discharge_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Responsáveis (N para N)
     */
    public function guardians()
    {
        return $this->belongsToMany(Guardian::class, 'patient_guardian')
            ->withPivot('relationship', 'is_primary', 'can_authorize')
            ->withTimestamps();
    }

    /**
     * Profissionais que atendem o paciente (N para N)
     */
    public function professionals()
    {
        return $this->belongsToMany(User::class, 'professional_patient')
            ->withPivot('is_primary', 'is_active', 'started_at', 'ended_at')
            ->withTimestamps();
    }

    /**
     * Sessões do paciente
     */
    public function sessions()
    {
        return $this->hasMany(TreatmentSession::class);
    }

    /**
     * Plano de saúde do paciente
     */
    public function healthInsurance()
    {
        return $this->belongsTo(HealthInsurance::class);
    }
}
