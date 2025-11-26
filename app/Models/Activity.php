<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'category_id',
        'created_by',

        'title',
        'short_goal',
        'description',

        'skill_area',
        'difficulty_level',
        'age_min',
        'age_max',
        'setting',

        'materials',
        'instructions_therapist',
        'instructions_family',
        'reinforcement_tips',

        'measurement_type',
        'mastery_criteria',
        'estimated_duration_minutes',

        'status',
        'is_global',
    ];

    protected $casts = [
        'age_min'                    => 'integer',
        'age_max'                    => 'integer',
        'estimated_duration_minutes' => 'integer',
        'is_global'                  => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ActivityCategory::class, 'category_id');
    }

    public function steps()
    {
        return $this->hasMany(ActivityStep::class)->orderBy('step_number');
    }
}
