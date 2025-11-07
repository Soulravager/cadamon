@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
     
        <h1 class="text-3xl text-center font-semibold text-green-800 mb-4">Admin Dashboard</h1>
        <p class="text-black-200 text-lg text-center">Welcome, <span>{{ auth()->guard('admin')->user()->username }}</span></p>
<form action="{{ route('admin.logout') }}" method="POST" class="text-right mt-4">
    @csrf
    <button 
        type="submit" 
        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
        Logout
    </button>
</form>

        <div class="mt-6">
            <h2 class="text-2xl text-gray-800 font-bold">Total Users: 
                <span class="text-green-400">{{ $totalUsers }}</span>
            </h2>
        </div>

        <div class="mt-8 overflow-x-auto bg-white rounded-lg shadow-lg">
            <table class="min-w-full bg-white border border-gray-300 rounded-lg shadow-md">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">ID</th>
                        <th class="py-3 px-4 text-left">Username</th>
                        <th class="py-3 px-4 text-left">Mobile</th>
                        <th class="py-3 px-4 text-left">Created At</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach($users as $user)
                        <tr class="hover:bg-gray-100 transition-all">
                            <td class="py-3 px-4">{{ substr($user->id, 0, 8) }}</td>
                            <td class="py-3 px-4">{{ $user->name }}</td>
                            <td class="py-3 px-4">{{ $user->mobile }}</td>
                            <td class="py-3 px-4">{{ $user->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
