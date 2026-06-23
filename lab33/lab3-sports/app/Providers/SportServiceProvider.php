<?php

namespace App\Providers;

use App\Contracts\ScheduleConflictCheckerInterface;
use App\Services\ScheduleConflictChecker;
// use App\Services\MockScheduleConflictChecker; // <- розкоментувати для підміни
use Illuminate\Support\ServiceProvider;

class SportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            ScheduleConflictCheckerInterface::class,
            ScheduleConflictChecker::class
            // MockScheduleConflictChecker::class  // <- підміна (1 рядок)
        );
    }

    public function boot(): void
    {
        //
    }
}
