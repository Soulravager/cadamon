<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-8">
        <h2 class="text-center text-2xl font-bold text-red-600 mb-6">Admin Register</h2>

        @if($errors->any())
            <p class="text-red-600 text-sm mb-3 text-center">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('admin.register.post') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input name="username" value="{{ old('username') }}"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mobile (optional)</label>
                <input name="mobileno" value="{{ old('mobileno') }}"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
                <small class="text-xs text-gray-500">Must be unique if provided.</small>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full border border-gray-300 rounded-md py-2 px-3 focus:ring-red-500 focus:border-red-500" />
            </div>

            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-2 rounded-md transition">
                Register
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('admin.login') }}" class="text-blue-600 hover:underline text-sm">
                Already admin? Login here
            </a>
        </div>
    </div>

</body>
</html>
