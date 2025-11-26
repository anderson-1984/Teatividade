<?php

namespace App\Models;

use App\Traits\HasTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TreatmentSession extends Model
{
    use HasFactory, SoftDeletes, HasTenant;

    protected $fillable = [
        'tenant_id',
        'patient_id',
        'user_id',
        'scheduled_at',
        'started_at',
        'ended_at',
        'duration',
        'status',
        'type',
        'objectives',
        'activities',
        'observations',
        'next_session_plan',
        'cancellation_reason',
        'cancelled_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Status constants
     */
    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_NO_SHOW = 'no_show';

    /**
     * Type constants
     */
    const TYPE_PRESENCIAL = 'presencial';
    const TYPE_ONLINE = 'online';
    const TYPE_DOMICILIAR = 'domiciliar';

    /**
     * Get the patient that owns the session
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Get the professional (user) that owns the session
     */
    public function professional()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the tenant that owns the session
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope to filter by status
     */
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope to filter by type
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter by patient
     */
    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope to filter by professional
     */
    public function scopeForProfessional($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter by date range
     */
    public function scopeDateRange($query, $start, $end)
    {
        return $query->whereBetween('scheduled_at', [$start, $end]);
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            self::STATUS_SCHEDULED => 'primary',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
            self::STATUS_NO_SHOW => 'warning',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            self::STATUS_SCHEDULED => 'Agendada',
            self::STATUS_COMPLETED => 'Concluída',
            self::STATUS_CANCELLED => 'Cancelada',
            self::STATUS_NO_SHOW => 'Falta',
            default => $this->status,
        };
    }

    /**
     * Get type label
     */
    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            self::TYPE_PRESENCIAL => 'Presencial',
            self::TYPE_ONLINE => 'Online',
            self::TYPE_DOMICILIAR => 'Domiciliar',
            default => $this->type,
        };
    }

    /**
     * Check if session can be edited
     */
    public function canEdit()
    {
        return in_array($this->status, [self::STATUS_SCHEDULED]);
    }

    /**
     * Check if session can be cancelled
     */
    public function canCancel()
    {
        return in_array($this->status, [self::STATUS_SCHEDULED]);
    }

    /**
     * Check if session can be started
     */
    public function canStart()
    {
        return $this->status === self::STATUS_SCHEDULED && !$this->started_at;
    }

    /**
     * Check if session can be completed
     */
    public function canComplete()
    {
        return in_array($this->status, [self::STATUS_SCHEDULED]) && $this->started_at;
    }

    /**
     * Mark session as started
     */
    public function markAsStarted()
    {
        $this->started_at = now();
        $this->save();
    }

    /**
     * Mark session as completed
     */
    public function markAsCompleted()
    {
        if (!$this->started_at) {
            $this->started_at = $this->scheduled_at;
        }
        if (!$this->ended_at) {
            $this->ended_at = now();
        }
        if (!$this->duration) {
            $this->duration = $this->started_at->diffInMinutes($this->ended_at);
        }
        $this->status = self::STATUS_COMPLETED;
        $this->save();
    }

    /**
     * Cancel the session
     */
    public function cancel($reason = null)
    {
        $this->status = self::STATUS_CANCELLED;
        $this->cancellation_reason = $reason;
        $this->cancelled_at = now();
        $this->save();
    }

    /**
     * Mark session as no show
     */
    public function markAsNoShow()
    {
        $this->status = self::STATUS_NO_SHOW;
        $this->save();
    }
}
