<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id', 'name', 'email', 'phone',
        'age', 'joined_at', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'joined_at' => 'date',
    ];

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
