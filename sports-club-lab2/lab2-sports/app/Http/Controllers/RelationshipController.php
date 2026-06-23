<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\Sport;
use Illuminate\Http\Request;

class RelationshipController extends Controller
{
    // GET /rel/coach-sport/{id}
    // belongsTo: тренер + його вид спорту
    public function coachWithSport($id)
    {
        $coach = Coach::with('sport')->findOrFail($id);
        return response()->json($coach);
    }

    // GET /rel/sport-coaches/{id}
    // hasMany: вид спорту + список тренерів
    public function sportCoaches($id)
    {
        $sport = Sport::with('coaches')->findOrFail($id);
        return response()->json($sport);
    }

    // GET /rel/member-schedules/{id}
    // belongsToMany через attendances
    public function memberSchedules($id)
    {
        $member = Member::with('schedules.coach', 'schedules.sport')->findOrFail($id);
        return response()->json($member);
    }

    // GET /rel/eager-loading
    // Eager loading кількох зв'язків одразу
    public function eagerLoading()
    {
        $schedules = Schedule::with(['coach', 'sport', 'attendances.member'])
            ->get();

        return response()->json($schedules);
    }

    // GET /rel/has-attendances
    // has(): тільки члени, що мають хоча б одне відвідування
    public function membersWithAttendances()
    {
        $members = Member::has('attendances')
            ->with('attendances')
            ->get();

        return response()->json($members);
    }

    // GET /rel/sport-filter/{sport_name}
    // whereHas(): члени конкретного виду спорту
    public function membersBySportName($sport_name)
    {
        $members = Member::whereHas('sport', function ($q) use ($sport_name) {
            $q->where('name', 'like', "%{$sport_name}%");
        })->with('sport')->get();

        return response()->json($members);
    }

    // GET /rel/with-count
    // withCount(): підрахунок зв'язаних записів без завантаження
    public function withCount()
    {
        $members = Member::withCount('attendances')
            ->orderByDesc('attendances_count')
            ->get();

        $coaches = Coach::withCount('schedules')
            ->orderByDesc('schedules_count')
            ->get();

        $sports = Sport::withCount(['coaches', 'members', 'schedules'])
            ->get();

        return response()->json([
            'members' => $members,
            'coaches' => $coaches,
            'sports'  => $sports,
        ]);
    }

    // POST /rel/add-attendance/{member_id}/{schedule_id}
    // Створення пов'язаного запису через зв'язок
    public function addAttendance(Request $request, $member_id, $schedule_id)
    {
        $member = Member::findOrFail($member_id);

        // Перевірка, що тренування існує
        Schedule::findOrFail($schedule_id);

        $attendance = $member->attendances()->create([
            'schedule_id' => $schedule_id,
            'attended'    => $request->boolean('attended', true),
            'notes'       => $request->input('notes'),
        ]);

        return response()->json($attendance->load('schedule'), 201);
    }

    // GET /rel/all-sports-with-data
    // Демонстрація вкладеного eager loading
    public function allSportsWithData()
    {
        $sports = Sport::with([
            'coaches',
            'schedules.coach',
            'schedules.attendances',
            'members',
        ])->get();

        return response()->json($sports);
    }
}
