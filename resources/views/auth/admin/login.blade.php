<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- ✅ Tailwind loads here --}}
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-8">
        <h2 class="text-center text-2xl font-bold text-red-600 mb-6">Admin Login</h2>

        @if($errors->any())
            <p class="text-red-600 text-sm mb-3 text-center">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input name="username" value="{{ old('username') }}"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
            </div>

            <label class="flex items-center text-sm text-gray-600">
                <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300">
                Remember me
            </label>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-md transition">
                Login
            </button>
        </form>

        {{-- <div class="text-center mt-4">
            <a href="{{ route('admin.register') }}" class="text-blue-600 hover:underline text-sm">
                Register New Admin
            </a>
        </div> --}}
    </div>

</body>
</html>
