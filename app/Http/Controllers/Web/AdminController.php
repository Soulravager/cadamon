<?php

namespace App\Http\Controllers\Web; 
use App\Models\User;
use App\Http\Controllers\Controller;
class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $totalUsers = $users->count();

        return view('admin.dashboard', compact('totalUsers', 'users'));
    }
}

