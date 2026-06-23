<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sport_id', 'name', 'email', 'age', 'phone', 'joined_at', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'joined_at' => 'date',
        'age'       => 'integer',
    ];

    protected $hidden = ['deleted_at'];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function schedules()
    {
        return $this->belongsToMany(Schedule::class, 'attendances')
                    ->withPivot('attended', 'notes')
                    ->withTimestamps();
    }
}
