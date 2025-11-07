<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Register</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4 py-6">

    <div class="flex flex-col md:flex-row bg-white rounded-2xl shadow-xl overflow-hidden w-full max-w-5xl">

        <div class="w-full md:w-1/2">
            <img src="/login/login.png" class="w-full h-40 md:h-full object-cover">
        </div>

        <div class="w-full md:w-1/2 flex flex-col justify-center px-6 sm:px-12 py-10">

            <a href="/" class="flex flex-col items-center md:items-start mb-8">
                <img src="/login/logosmall.png" class="w-12 h-12 mb-2">
                <img src="/login/TextLogo.png" class="w-52 sm:w-64 object-contain">
            </a>

            <h2 class="text-xl sm:text-2xl font-semibold mb-6 text-gray-800">Register a new account</h2>

            @if($errors->any())
                <p class="text-red-600 text-sm mb-3 text-center">{{ $errors->first() }}</p>
            @endif

            <form id="registration-form" method="POST" action="{{ route('user.register.post') }}" class="space-y-1">
                @csrf

                <div>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Name"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
                    <p id="name-error" class="error-message text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" placeholder="Mobile Number"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
                    <p id="mobile-error" class="error-message text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <input type="password" id="password" name="password" placeholder="Password"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
                    <p id="password-error" class="error-message text-red-600 text-sm mt-1"></p>
                </div>

                <div>
                    <input type="password" name="password_confirmation" placeholder="Confirm password"
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:ring-2 focus:ring-green-600 focus:outline-none" required>
                </div><br>

                <button type="submit" class="w-full bg-black hover:bg-gray-800 text-white font-semibold py-2 rounded-md shadow ">
                    Register
                </button>
            </form>

            <div class="mt-2 text-sm">
                <span class="text-gray-700">Already have an account? </span>
                <a href="{{ route('user.login') }}" class="text-blue-700 font-medium hover:underline">Login here</a>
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
function validateName() {
    const name = document.getElementById('name');
    const nameError = document.getElementById('name-error');
    const namePattern = /^[a-zA-Z]{2,}$/;
    if (!namePattern.test(name.value)) {
        nameError.textContent = 'Name must be at least 2 letters and alphabets only';
        nameError.classList.add('show');
    } else {
        nameError.textContent = '';
        nameError.classList.remove('show');
    }
}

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

function validatePassword() {
    const password = document.getElementById('password');
    const passwordError = document.getElementById('password-error');
    if (password.value.length < 6) {
        passwordError.textContent = 'Password must be at least 6 characters';
        passwordError.classList.add('show');
    } else {
        passwordError.textContent = '';
        passwordError.classList.remove('show');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('name').addEventListener('input', validateName);
    document.getElementById('mobile').addEventListener('input', validateMobile);
    document.getElementById('password').addEventListener('input', validatePassword);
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