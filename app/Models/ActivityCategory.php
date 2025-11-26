<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
        'color',
        'icon',
        'is_default',
        'order',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function activities()
    {
        return $this->hasMany(Activity::class, 'category_id');
    }
}
