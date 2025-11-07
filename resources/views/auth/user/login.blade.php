<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-6">

    <div class="flex flex-col md:flex-row bg-white rounded-2xl shadow-xl overflow-hidden w-full max-w-5xl">

        <div class="w-full md:w-1/2">
            <img src="/login/login.png" alt="Cardamom login"
                 class="w-full h-40 md:h-full object-cover" />
        </div>

        <div class="w-full md:w-1/2 flex flex-col justify-center px-6 sm:px-12 py-10">

            <a href="/" class="flex flex-col items-center md:items-start mb-8">
                <img src="/login/logosmall.png" alt="Cardamom logo" class="w-12 h-12 mb-2">
                <img src="/login/TextLogo.png" alt="Cardamom Auction Text" class="w-52 sm:w-64 object-contain">
            </a>

            <h2 class="text-xl sm:text-2xl font-semibold mb-6 text-gray-800">
                Sign into your account
            </h2>

            @if($errors->any())
                <p class="text-red-600 text-sm mb-3 text-center">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('user.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" placeholder="Mobile Number"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required />
                    <p id="mobile-error" class="error-message text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <input type="password" name="password" placeholder="************"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required />
                </div>

                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300">
                    Remember me
                </label>

                <button type="submit"
                    class="w-full bg-black hover:bg-gray-800 text-white font-semibold py-2 rounded-md shadow transition-colors">
                    Login
                </button>
            </form>

            <div class="mt-4 text-sm text-gray-600">
                <a href="#" class="hover:underline">Forgot password?</a>
            </div>

            <div class="mt-2 text-sm">
                <span class="text-gray-700">Don't have an account? </span>
                <a href="{{ route('user.register') }}" class="text-blue-700 font-medium hover:underline">Register here</a>
            </div>

            <div class="text-xs text-gray-500 mt-8 border-t border-gray-200 pt-4 flex flex-wrap gap-2 justify-center md:justify-start">
                <a href="https://cardamomauction.com/terms" class="hover:underline">Terms of use</a>
                <span>|</span>
                <a href="https://cardamomauction.com/terms" class="hover:underline">Privacy policy</a>
            </div>

        </div>
    </div>

</body>

</html>

<script>
function validateMobile() {
    const mobile = document.getElementById('mobile');
    const mobileError = document.getElementById('mobile-error');
    const mobilePattern = /^\d{10}$/;

    if (!mobilePattern.test(mobile.value)) {
        mobileError.textContent = 'Mobile number must be exactly 10 digits';
        mobileError.classList.add('show');
    } else {
        mobileError.textContent = '';
        mobileError.classList.remove('show'); 
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('mobile').addEventListener('input', validateMobile);
});
</script>
<style>        
        .error-message {
            height: 1.5rem; 
            opacity: 0;
            overflow: hidden;
            transition: opacity 0.3s ease;
        }

        .error-message.show {
            opacity: 1;
        }
</style>