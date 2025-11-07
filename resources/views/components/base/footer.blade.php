<footer class="bg-green-50 text-green-900 border-t border-green-200 py-6 overflow-x-hidden">

    <div class="container mx-auto px-6">

        <div class="flex flex-col md:flex-row items-center md:items-start justify-between gap-6">

            <div class="flex flex-col md:flex-row md:items-center gap-6 w-full md:w-auto">
                <img src="{{ asset('assets/core/logo.png') }}" alt="Logo"
                    class="w-12 h-12 lg:h-14 lg:w-14 object-contain mx-auto md:mx-0">

                <nav class="grid grid-cols-2 md:flex md:flex-row items-center justify-center md:justify-start gap-3 md:gap-8 text-sm font-medium text-center md:text-left w-full md:w-auto">
                    <a href="#" class="hover:text-green-700 transition">Auction</a>
                    <a href="#" class="hover:text-green-700 transition">Buy & Sell</a>
                    <a href="#" class="hover:text-green-700 transition">Data Analysis</a>
                    <a href="{{ url('/contacts') }}" class="hover:text-green-700 transition">Contact</a>
                </nav>
            </div>

            <form action="#" method="POST" class="flex w-full md:w-auto items-center justify-center md:justify-end space-x-2">
                @csrf
                <input
                    type="email"
                    name="email"
                    placeholder="Join our Newsletter"
                    class="w-full md:w-72 px-3 py-2 border border-green-200 rounded focus:outline-none focus:ring-1 focus:ring-green-400 text-sm"
                >
                <button
                    type="submit"
                    class="bg-green-700 text-white text-sm px-4 py-2 rounded hover:bg-green-800 transition"
                >
                    SEND
                </button>
            </form>

        </div>

        <div class="border-t border-green-200 my-5"></div>

        <div class="flex flex-col md:flex-row items-center justify-between gap-4 text-sm">

            <nav class="flex flex-wrap justify-center md:justify-start gap-6 font-medium">
                <a href="{{ url('/about') }}" class="hover:text-green-700 transition">About</a>
                <a href="{{ url('/faq') }}" class="hover:text-green-700 transition">FAQ</a>
                <a href="#" class="hover:text-green-700 transition">Download</a>
                <a href="#" class="hover:text-green-700 transition">Terms</a>
            </nav>

            <div class="flex justify-center md:justify-end space-x-4">
                <a href="#" class="text-green-800 hover:text-green-600 text-lg transition">
                    <i class="fab fa-facebook-f"></i>
                </a>
            </div>

        </div>

    </div>

</footer>
