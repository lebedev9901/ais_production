<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with('workers')
            ->where('site_id', auth()->user()->site_id)
            ->latest()
            ->get();

        return view('master.teams.index', compact('teams'));
    }

    public function create()
    {
        $workers = User::where('site_id', auth()->user()->site_id)
            ->where('role', 'worker')
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        return view('master.teams.create', compact('workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'workers' => ['required', 'array', 'min:1'],
            'workers.*' => ['exists:users,id'],
        ]);

        $team = Team::create([
            'site_id' => auth()->user()->site_id,
            'created_by' => auth()->id(),
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        $team->workers()->sync($validated['workers']);

        return redirect()
            ->route('master.teams.index')
            ->with('success', 'Команда создана');
    }
}
