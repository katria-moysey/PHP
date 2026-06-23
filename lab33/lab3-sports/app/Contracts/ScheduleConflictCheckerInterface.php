<?php

namespace App\Contracts;

use App\Models\Schedule;
use App\Models\Coach;

interface ScheduleConflictCheckerInterface
{
    /**
     * Перевіряє, чи є у тренера конфлікт розкладу.
     */
    public function hasCoachConflict(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): bool;

    /**
     * Повертає список конфліктуючих тренувань.
     */
    public function getConflicts(
        Coach $coach,
        string $startTime,
        int $durationMinutes,
        ?int $excludeId = null
    ): array;

    /**
     * Перевіряє, чи не перевищено ліміт учасників.
     */
    public function isScheduleFull(Schedule $schedule): bool;
}
