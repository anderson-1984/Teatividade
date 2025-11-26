<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityStep extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'step_number',
        'description',
        'prompt_type',
        'notes',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
