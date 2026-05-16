<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('site')
            ->latest()
            ->get();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $sites = Site::where('is_active', true)->get();

        return view('admin.users.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_id' => ['required', 'exists:sites,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'personnel_number' => ['nullable', 'string', 'max:50'],
            'login' => ['nullable', 'string', 'max:100', 'unique:users,login'],
            'password' => ['nullable', 'string', 'min:6'],
            'pin' => ['nullable', 'string', 'min:4', 'max:10'],
            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'global_manager',
                    'site_manager',
                    'master',
                    'worker',
                    'storekeeper',
                    'quality_control',
                ]),
            ],
        ]);

        if ($validated['role'] === 'worker' && empty($validated['pin'])) {
            return back()
                ->withErrors(['pin' => 'Для работника обязательно нужен PIN'])
                ->withInput();
        }

        if ($validated['role'] !== 'worker' && empty($validated['password'])) {
            return back()
                ->withErrors(['password' => 'Для этой роли обязателен пароль'])
                ->withInput();
        }

        User::create([
            'site_id' => $validated['site_id'],
            'full_name' => $validated['full_name'],
            'personnel_number' => $validated['personnel_number'] ?? null,
            'login' => $validated['login'] ?? null,
            'password' => ! empty($validated['password'])
                ? Hash::make($validated['password'])
                : null,
            'pin' => ! empty($validated['pin'])
                ? Hash::make($validated['pin'])
                : null,
            'role' => $validated['role'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Пользователь создан');
    }
}
