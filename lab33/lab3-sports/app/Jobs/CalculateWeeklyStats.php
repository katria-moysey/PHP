<?php

namespace App\Jobs;

use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class CalculateWeeklyStats implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(
        public Member $member
    ) {}

    public function handle(): void
    {
        $weekAgo = now()->subWeek();

        $weeklyCount = $this->member
            ->attendances()
            ->where('attended', true)
            ->where('created_at', '>=', $weekAgo)
            ->count();

        $totalCount = $this->member
            ->attendances()
            ->where('attended', true)
            ->count();

        Log::channel('single')->info('CalculateWeeklyStats виконано', [
            'member_id'       => $this->member->id,
            'member_name'     => $this->member->name,
            'weekly_attended' => $weeklyCount,
            'total_attended'  => $totalCount,
            'calculated_at'   => now()->toDateTimeString(),
        ]);

        // Тут можна оновити кешоване поле або надіслати звіт:
        // $this->member->update(['weekly_stats_count' => $weeklyCount]);
    }

    public function failed(Throwable $e): void
    {
        Log::error('CalculateWeeklyStats ПОМИЛКА', [
            'member_id' => $this->member->id,
            'error'     => $e->getMessage(),
            'trace'     => $e->getTraceAsString(),
        ]);
    }
}
