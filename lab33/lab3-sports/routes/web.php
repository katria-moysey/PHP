<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified', 'log.duration'])->group(function () {

    // Dashboard — загальна статистика
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Члени клубу
    Route::resource('members', MemberController::class);

    // Розклад тренувань
    Route::resource('schedules', ScheduleController::class);

    // Запис відвідування — захищений перевіркою членства
    Route::post('/schedules/{schedule}/attendance', [ScheduleController::class, 'recordAttendance'])
         ->middleware('membership.active')
         ->name('schedules.attendance');
});

require __DIR__ . '/auth.php';
