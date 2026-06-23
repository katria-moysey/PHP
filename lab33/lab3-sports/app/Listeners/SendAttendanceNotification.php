<?php

namespace App\Listeners;

use App\Events\AttendanceRecorded;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

/**
 * Асинхронний слухач — виконується через чергу (ShouldQueue).
 * Потрібен queue:work для обробки.
 */
class SendAttendanceNotification implements ShouldQueue
{
    public string $queue = 'notifications';

    public function handle(AttendanceRecorded $event): void
    {
        Log::channel('single')->info('AttendanceRecorded [ASYNC listener via queue]', [
            'member_email' => $event->member->email,
            'member_name'  => $event->member->name,
            'sport'        => $event->schedule->sport?->name,
            'start_time'   => $event->schedule->start_time,
        ]);

        // Реальне надсилання email (розкоментувати після налаштування mail):
        // Mail::to($event->member->email)
        //     ->send(new AttendanceConfirmationMail($event));
    }
}
