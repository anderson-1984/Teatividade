<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasTenant;

class Guardian extends Model
{
    use SoftDeletes, HasTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'email',
        'phone',
        'cpf',
        'address',
        'birth_date',
        'occupation',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    /**
     * Pacientes (N para N)
     */
    public function patients()
    {
        return $this->belongsToMany(Patient::class, 'patient_guardian')
            ->withPivot('relationship', 'is_primary', 'can_authorize')
            ->withTimestamps();
    }
}
