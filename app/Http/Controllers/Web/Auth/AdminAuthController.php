<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.admin.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required','string','max:255','unique:admins,username'],
            'mobileno' => ['nullable','string','max:20','unique:admins,mobileno'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $admin = Admin::create([
            'id'       => (string) Str::uuid(),
            'username' => $data['username'],
            'mobileno' => $data['mobileno'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::guard('admin')->login($admin);
        return redirect()->route('admin.dashboard')->with('status','Admin registered.');
    }

    public function showLogin()
    {
        return view('auth.admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('status','Logged in.');
        }

        return back()->withErrors(['username' => 'Invalid credentials'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('status','Logged out.');
    }
}
