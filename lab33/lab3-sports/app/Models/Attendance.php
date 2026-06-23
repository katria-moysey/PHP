<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = ['schedule_id', 'member_id', 'attended', 'notes'];

    protected $casts = ['attended' => 'boolean'];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
