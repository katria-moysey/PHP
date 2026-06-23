<?php

namespace App\Services;

use App\Contracts\ScheduleConflictCheckerInterface;
use App\Models\Schedule;
use App\Models\Coach;
use Carbon\Carbon;

class ScheduleConflictChecker implements ScheduleConflictCheckerInterface
{
    public function hasCoachConflict(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): bool {
        return count($this->getConflicts($coach, $startTime, $durationMinutes, $excludeId)) > 0;
    }

    public function getConflicts(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): array {
        $newStart = Carbon::parse($startTime);
        $newEnd   = $newStart->copy()->addMinutes($durationMinutes);

        $query = Schedule::where('coach_id', $coach->id);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get()->filter(function (Schedule $s) use ($newStart, $newEnd) {
            $sStart = Carbon::parse($s->start_time);
            $sEnd   = $sStart->copy()->addMinutes($s->duration_minutes);
            return $newStart < $sEnd && $newEnd > $sStart;
        })->values()->toArray();
    }

    public function isScheduleFull(Schedule $schedule): bool
    {
        return $schedule->attendances()->count() >= $schedule->max_participants;
    }
}
