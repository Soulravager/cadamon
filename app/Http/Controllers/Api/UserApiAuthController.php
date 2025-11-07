<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserApiAuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:255'],
            'mobile'   => ['required','string','max:20','unique:users,mobile'],
            'password' => ['required','string','min:6'],
        ]);

        $user = User::create([
            'id'       => (string) Str::uuid(),
            'name'     => $data['name'],
            'mobile'   => $data['mobile'],
            'password' => Hash::make($data['password']),
        ]);

        $token = $user->createToken('user-token')->accessToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'mobile'   => ['required','string'],
            'password' => ['required','string'],
        ]);

        $user = User::where('mobile', $data['mobile'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $token = $user->createToken('user-token')->accessToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
        ]);
    }
}
