<?php

namespace App\Listeners;

use App\Events\AttendanceRecorded;
use Illuminate\Support\Facades\Log;

/**
 * Синхронний слухач — виконується одразу в тому ж HTTP-запиті.
 * БЕЗ ShouldQueue.
 */
class LogAttendance
{
    public function handle(AttendanceRecorded $event): void
    {
        Log::channel('single')->info('AttendanceRecorded [SYNC listener]', [
            'member_id'   => $event->member->id,
            'member_name' => $event->member->name,
            'schedule_id' => $event->schedule->id,
            'sport'       => $event->schedule->sport?->name,
            'attended'    => $event->attendance->attended,
            'timestamp'   => now()->toDateTimeString(),
        ]);
    }
}
