<?php

namespace App\Events;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Schedule;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AttendanceRecorded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Attendance $attendance,
        public Schedule   $schedule,
        public Member     $member
    ) {}
}
