<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.user.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'mobile'   => ['required','string','max:20','unique:users,mobile'],
            'password' => ['required','string','min:6','confirmed'],
        ]);

        $user = User::create([
            'id'       => (string) Str::uuid(),
            'name'     => $data['name'],
            'mobile'   => $data['mobile'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::guard('web')->login($user);
        return redirect()->route('home')->with('status','Registered successfully.');
    }

    public function showLogin()
    {
        return view('auth.user.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'mobile'   => ['required','string'],
            'password' => ['required','string'],
        ]);

        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('home')->with('status','Logged in.');
        }

        return back()->withErrors(['mobile' => 'Invalid credentials'])->onlyInput('mobile');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('status','Logged out.');
    }

}
