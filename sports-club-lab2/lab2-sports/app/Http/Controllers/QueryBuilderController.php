<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QueryBuilderController extends Controller
{
    // GET /qb/all
    public function all()
    {
        $members = DB::table('members')->get();
        return response()->json($members);
    }

    // GET /qb/filter
    public function filter()
    {
        $members = DB::table('members')
            ->where('is_active', true)
            ->orWhere('age', '>', 30)
            ->whereIn('sport_id', [1, 2, 3])
            ->whereBetween('age', [18, 60])
            ->whereNull('deleted_at')
            ->get();

        return response()->json($members);
    }

    // GET /qb/selected-columns
    public function selectedColumns()
    {
        $data = DB::table('members')
            ->select('name', 'email', 'age as years_old', 'sport_id')
            ->where('is_active', true)
            ->get();

        return response()->json($data);
    }

    // GET /qb/paginated
    public function paginated()
    {
        $data = DB::table('members')
            ->orderBy('name')
            ->paginate(10);

        return response()->json($data);
    }

    // GET /qb/aggregates
    public function aggregates()
    {
        $stats = [
            'members_count'    => DB::table('members')->count(),
            'avg_age'          => DB::table('members')->avg('age'),
            'min_age'          => DB::table('members')->min('age'),
            'max_age'          => DB::table('members')->max('age'),
            'total_experience' => DB::table('coaches')->sum('experience_years'),
        ];

        return response()->json($stats);
    }

    // GET /qb/join-inner
    public function joinInner()
    {
        $rows = DB::table('schedules')
            ->join('coaches',     'coaches.id',              '=', 'schedules.coach_id')
            ->join('sports',      'sports.id',               '=', 'schedules.sport_id')
            ->join('attendances', 'attendances.schedule_id', '=', 'schedules.id')
            ->select(
                'schedules.id as schedule_id',
                'sports.name as sport',
                'coaches.name as coach',
                'schedules.start_time',
                DB::raw('COUNT(attendances.id) as total_attendances')
            )
            ->groupBy('schedules.id', 'sports.name', 'coaches.name', 'schedules.start_time')
            ->orderByDesc('total_attendances')
            ->get();

        return response()->json($rows);
    }

    // GET /qb/join-left
    public function joinLeft()
    {
        $rows = DB::table('members')
            ->leftJoin('attendances', 'attendances.member_id', '=', 'members.id')
            ->select(
                'members.id',
                'members.name',
                'members.email',
                DB::raw('COUNT(attendances.id) as attendance_count')
            )
            ->groupBy('members.id', 'members.name', 'members.email')
            ->orderBy('members.name')
            ->get();

        return response()->json($rows);
    }

    // GET /qb/join-right
    public function joinRight()
    {
        $rows = DB::table('coaches')
            ->rightJoin('sports', 'sports.id', '=', 'coaches.sport_id')
            ->select(
                'sports.name as sport_name',
                DB::raw('COUNT(coaches.id) as coaches_count')
            )
            ->groupBy('sports.id', 'sports.name')
            ->orderByDesc('coaches_count')
            ->get();

        return response()->json($rows);
    }

    // GET /qb/insert-update-delete
    public function insertUpdateDelete()
    {
        $id = DB::table('members')->insertGetId([
            'name'       => 'QB Test Member',
            'email'      => 'qb.test.' . time() . '@example.com',
            'age'        => 25,
            'sport_id'   => 1,
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $updated = DB::table('members')
            ->where('id', $id)
            ->update(['age' => 26, 'updated_at' => now()]);

        $deleted = DB::table('members')
            ->where('id', $id)
            ->delete();

        return response()->json([
            'inserted_id'  => $id,
            'updated_rows' => $updated,
            'deleted_rows' => $deleted,
        ]);
    }
}
