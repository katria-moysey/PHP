<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Coach;
use App\Models\Schedule;
use App\Models\Sport;
use App\Models\Attendance;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard', [
            'stats' => [
                'total_members'     => Member::count(),
                'active_members'    => Member::where('is_active', true)->count(),
                'total_coaches'     => Coach::count(),
                'total_schedules'   => Schedule::count(),
                'total_sports'      => Sport::count(),
                'today_attendances' => Attendance::whereDate('created_at', today())->count(),
            ],
            'recentSchedules' => Schedule::with(['coach', 'sport'])
                ->orderBy('start_time')
                ->limit(5)
                ->get(),
        ]);
    }
}
