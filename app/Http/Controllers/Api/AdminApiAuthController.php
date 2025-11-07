<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminApiAuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required','string','max:255','unique:admins,username'],
            'mobileno' => ['nullable','string','max:20','unique:admins,mobileno'],
            'password' => ['required','string','min:6'],
        ]);

        $admin = Admin::create([
            'id'       => (string) Str::uuid(),
            'username' => $data['username'],
            'mobileno' => $data['mobileno'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        $token = $admin->createToken('admin-token')->accessToken;

        return response()->json([
            'admin' => $admin,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required','string'],
            'password' => ['required','string'],
        ]);

        $admin = Admin::where('username', $data['username'])->first();

        if (!$admin || !Hash::check($data['password'], $admin->password)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $token = $admin->createToken('admin-token')->accessToken;

        return response()->json([
            'admin' => $admin,
            'token' => $token,
        ]);
    }
}
