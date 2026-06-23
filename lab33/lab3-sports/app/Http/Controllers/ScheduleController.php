<?php

namespace App\Http\Controllers;

use App\Contracts\ScheduleConflictCheckerInterface;
use App\Events\AttendanceRecorded;
use App\Jobs\CalculateWeeklyStats;
use App\Models\Coach;
use App\Models\Member;
use App\Models\Schedule;
use App\Models\Sport;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ScheduleController extends Controller
{
    /**
     * Service Container автоматично розв'язує залежність через type-hinting.
     */
    public function __construct(
        private ScheduleConflictCheckerInterface $conflictChecker
    ) {}

    public function index()
    {
        return Inertia::render('schedules/Index', [
            'schedules' => Schedule::with(['coach', 'sport'])
                ->withCount('attendances')
                ->orderBy('start_time')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('schedules/Create', [
            'sports'  => Sport::where('is_active', true)->get(['id', 'name']),
            'coaches' => Coach::where('is_active', true)->get(['id', 'name', 'sport_id']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sport_id'         => ['required', 'exists:sports,id'],
            'coach_id'         => ['required', 'exists:coaches,id'],
            'start_time'       => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'location'         => ['nullable', 'string', 'max:150'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $coach = Coach::findOrFail($validated['coach_id']);

        if ($this->conflictChecker->hasCoachConflict(
            $coach,
            $validated['start_time'],
            $validated['duration_minutes']
        )) {
            return back()->withErrors([
                'start_time' => 'Тренер вже має тренування в цей час!',
            ]);
        }

        Schedule::create($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Тренування успішно додано!');
    }

    public function show(Schedule $schedule)
    {
        return Inertia::render('schedules/Show', [
            'schedule' => $schedule->load(['coach', 'sport', 'attendances.member']),
        ]);
    }

    public function edit(Schedule $schedule)
    {
        return Inertia::render('schedules/Edit', [
            'schedule' => $schedule,
            'sports'   => Sport::where('is_active', true)->get(['id', 'name']),
            'coaches'  => Coach::where('is_active', true)->get(['id', 'name', 'sport_id']),
        ]);
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'sport_id'         => ['required', 'exists:sports,id'],
            'coach_id'         => ['required', 'exists:coaches,id'],
            'start_time'       => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'location'         => ['nullable', 'string', 'max:150'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $coach = Coach::findOrFail($validated['coach_id']);

        if ($this->conflictChecker->hasCoachConflict(
            $coach,
            $validated['start_time'],
            $validated['duration_minutes'],
            $schedule->id
        )) {
            return back()->withErrors([
                'start_time' => 'Тренер вже має тренування в цей час!',
            ]);
        }

        $schedule->update($validated);

        return redirect()->route('schedules.index')
            ->with('success', 'Тренування оновлено!');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Тренування видалено.');
    }

    /**
     * Записати відвідування (захищений middleware membership.active).
     */
    public function recordAttendance(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'attended'  => ['required', 'boolean'],
            'notes'     => ['nullable', 'string', 'max:500'],
        ]);

        if ($this->conflictChecker->isScheduleFull($schedule)) {
            return back()->withErrors([
                'member_id' => 'Тренування вже заповнено! Немає вільних місць.',
            ]);
        }

        $member = Member::findOrFail($validated['member_id']);

        $attendance = $schedule->attendances()->create([
            'member_id' => $member->id,
            'attended'  => $validated['attended'],
            'notes'     => $validated['notes'] ?? null,
        ]);

        // Dispatch Event → 2 Listeners (sync + async)
        AttendanceRecorded::dispatch($attendance, $schedule, $member);

        // Dispatch Job з затримкою → Queue
        CalculateWeeklyStats::dispatch($member)->delay(now()->addMinutes(1));

        return back()->with('success', 'Відвідування успішно записано!');
    }
}
