<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Sport;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::with('sport')->withCount('attendances');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        return Inertia::render('members/Index', [
            'members' => $query->paginate(10)->withQueryString(),
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('members/Create', [
            'sports' => Sport::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sport_id'  => ['required', 'exists:sports,id'],
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'unique:members,email'],
            'age'       => ['nullable', 'integer', 'min:6', 'max:100'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'joined_at' => ['nullable', 'date'],
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Члена клубу успішно додано!');
    }

    public function show(Member $member)
    {
        return Inertia::render('members/Show', [
            'member'      => $member->load(['sport', 'attendances.schedule.coach']),
            'attendances' => $member->attendances()
                ->with('schedule.sport')
                ->latest()
                ->paginate(5),
        ]);
    }

    public function edit(Member $member)
    {
        return Inertia::render('members/Edit', [
            'member' => $member,
            'sports' => Sport::where('is_active', true)->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'sport_id'  => ['required', 'exists:sports,id'],
            'name'      => ['required', 'string', 'max:150'],
            'email'     => ['required', 'email', 'unique:members,email,id,' . $member->id],
            'age'       => ['nullable', 'integer', 'min:6', 'max:100'],
            'phone'     => ['nullable', 'string', 'max:20'],
            'is_active' => ['boolean'],
        ]);

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Дані члена клубу оновлено!');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Члена клубу видалено.');
    }
}
