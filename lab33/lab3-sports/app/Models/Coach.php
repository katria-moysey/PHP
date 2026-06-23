<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coach extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id', 'name', 'email', 'phone',
        'experience_years', 'bio', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
