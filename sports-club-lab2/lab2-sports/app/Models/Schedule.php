<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id', 'coach_id', 'start_time',
        'duration_minutes', 'location', 'max_participants', 'is_cancelled',
    ];

    protected $casts = [
        'start_time'       => 'datetime',
        'is_cancelled'     => 'boolean',
        'max_participants' => 'integer',
        'duration_minutes' => 'integer',
    ];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function coach()
    {
        return $this->belongsTo(Coach::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'attendances')
                    ->withPivot('attended', 'notes')
                    ->withTimestamps();
    }
}
