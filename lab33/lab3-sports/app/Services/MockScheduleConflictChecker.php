<?php

namespace App\Services;

use App\Contracts\ScheduleConflictCheckerInterface;
use App\Models\Schedule;
use App\Models\Coach;

/**
 * Тестова реалізація — завжди повертає "немає конфліктів".
 * Щоб переключитись: змінити один рядок у SportServiceProvider:
 *   ScheduleConflictChecker::class  →  MockScheduleConflictChecker::class
 */
class MockScheduleConflictChecker implements ScheduleConflictCheckerInterface
{
    public function hasCoachConflict(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): bool {
        return false; // завжди вільно
    }

    public function getConflicts(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): array {
        return [];
    }

    public function isScheduleFull(Schedule $schedule): bool
    {
        return false; // завжди є місця
    }
}
