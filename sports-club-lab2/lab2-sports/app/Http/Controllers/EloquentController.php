<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Sport;
use Illuminate\Http\Request;

class EloquentController extends Controller
{
    // GET /eq/index
    public function index()
    {
        $all    = Member::all();
        $active = Member::where('is_active', true)
            ->orderBy('name')
            ->take(10)
            ->get();

        return response()->json([
            'all_count'    => $all->count(),
            'top10_active' => $active,
        ]);
    }

    // GET /eq/show/{id}
    public function show($id)
    {
        $member = Member::findOrFail($id);
        return response()->json($member);
    }

    // POST /eq/store
    public function store(Request $request)
    {
        $data = $request->validate([
            'sport_id' => ['required', 'exists:sports,id'],
            'name'     => ['required', 'string', 'max:150'],
            'email'    => ['required', 'email', 'unique:members,email'],
            'age'      => ['nullable', 'integer', 'min:6', 'max:100'],
            'phone'    => ['nullable', 'string', 'max:20'],
        ]);

        $member = Member::create($data);
        return response()->json($member, 201);
    }

    // PUT /eq/update/{id}
    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $member->update($request->only(['name', 'email', 'age', 'phone']));
        return response()->json($member);
    }

    // DELETE /eq/destroy/{id}
    public function destroy($id)
    {
        Member::destroy($id);
        return response()->json(['deleted' => true]);
    }

    // GET /eq/stats
    public function stats()
    {
        return response()->json([
            'total_members'  => Member::count(),
            'active_members' => Member::where('is_active', true)->count(),
            'avg_age'        => round(Member::avg('age'), 1),
            'min_age'        => Member::min('age'),
            'max_age'        => Member::max('age'),
            'total_sports'   => Sport::count(),
        ]);
    }

    // GET /eq/big-data
    public function bigData()
    {
        gc_collect_cycles();

        // chunk()
        $before = memory_get_peak_usage(true);
        Member::chunk(200, function ($members) {
            // обробка пакету
        });
        $chunkMem = memory_get_peak_usage(true) - $before;

        gc_collect_cycles();

        // cursor()
        $before = memory_get_peak_usage(true);
        foreach (Member::cursor() as $member) {
            // обробка одного запису
        }
        $cursorMem = memory_get_peak_usage(true) - $before;

        gc_collect_cycles();

        // lazy()
        $before = memory_get_peak_usage(true);
        foreach (Member::lazy() as $member) {
            // обробка одного запису
        }
        $lazyMem = memory_get_peak_usage(true) - $before;

        return response()->json([
            'chunk_bytes'  => $chunkMem,
            'cursor_bytes' => $cursorMem,
            'lazy_bytes'   => $lazyMem,
            'chunk_kb'     => round($chunkMem / 1024, 2),
            'cursor_kb'    => round($cursorMem / 1024, 2),
            'lazy_kb'      => round($lazyMem / 1024, 2),
        ]);
    }
}
