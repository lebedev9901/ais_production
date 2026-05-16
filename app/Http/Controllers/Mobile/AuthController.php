<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('mobile.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'personnel_number' => ['required', 'string'],
            'pin' => ['required', 'string']
        ]);

        $user = User::where('personnel_number', $request->personnel_number)
        ->where('role', 'worker')
        ->where('is_active', true)
        ->first();

        if(! $user || ! Hash::check($request->pin, $user->pin)){
            return back()
            ->withErrors(['login' => 'Неверный табельный номер или PIN'])
            ->withInput();
        }

        Auth::login($user);

        $request->session()->regenerate();

        $user->update([
            'last_login_at' => now()
        ]);

        return redirect()->route('mobile.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mobile.login');
    }
}
