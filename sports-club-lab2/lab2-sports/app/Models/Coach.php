<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coach extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sport_id', 'name', 'email', 'phone', 'experience_years', 'is_active',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'experience_years' => 'integer',
    ];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
