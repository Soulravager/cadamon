<header x-data="{ open: false }" class="bg-gray-50 shadow-sm overflow-x-hidden">

    <div class="container mx-auto flex items-center justify-between px-6 py-3">

        <a href="{{ url('/') }}" class="flex items-center space-x-2">
            <img src="{{ asset('core/logo.png') }}" alt="Logo" class="w-16 h-16 sm:w-18 sm:h-18  lg:w-19 lg:h-19 object-contain">
        </a>

        <nav class="hidden md:flex space-x-8 text-[17px] font-semibold">

            <a href="{{ url('/') }}"
               class="uppercase transition {{ request()->is('/') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                HOME
            </a>

            <a href="{{ url('/story') }}"
               class="uppercase transition {{ request()->is('story') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                HISTORY
            </a>

            <a href="{{ url('/contacts') }}"
               class="uppercase transition {{ request()->is('contacts') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                CONTACTS
            </a>

            <a href="{{ url('/faq') }}"
               class="uppercase transition {{ request()->is('faq') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                FAQ
            </a>

            @auth('web')
                <a href="{{ url('/') }}"
                   class="uppercase transition {{ request()->is('profile') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                    {{ strtoupper(auth('web')->user()->name) }}
                </a>

                <form action="{{ route('user.logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="uppercase text-lime-600 hover:text-red-700 transition">
                        LOGOUT
                    </button>
                </form>
            @else
                <a href="{{ route('user.login') }}"
                   class="uppercase transition {{ request()->is('login') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                    LOGIN
                </a>

                <a href="{{ route('user.register') }}"
                   class="uppercase transition {{ request()->is('register') ? 'text-green-800' : 'text-lime-600 hover:text-green-700' }}">
                    REGISTER
                </a>
            @endauth

        </nav>

        <button @click="open = !open" class="md:hidden text-gray-700 focus:outline-none text-2xl">
            <i x-show="!open" class="fa fa-bars"></i>
            <i x-show="open" class="fa fa-times"></i>
        </button>

    </div>

    <nav x-show="open" x-transition
         class="md:hidden flex flex-col items-center bg-gray-50 space-y-4 py-4 shadow-inner text-sm font-semibold">

        <a href="{{ url('/') }}" class="uppercase hover:text-green-700 transition" @click="open=false">HOME</a>
        <a href="{{ url('/history') }}" class="uppercase hover:text-green-700 transition" @click="open=false">HISTORY</a>
        <a href="{{ url('/contacts') }}" class="uppercase hover:text-green-700 transition" @click="open=false">CONTACTS</a>
        <a href="{{ url('/faq') }}" class="uppercase hover:text-green-700 transition" @click="open=false">FAQ</a>

        @auth('web')
            <a href="{{ url('/profile') }}" @click="open=false"
               class="uppercase hover:text-green-700 transition">
                {{ strtoupper(auth('web')->user()->name) }}
            </a>

            <form action="{{ route('user.logout') }}" method="POST" class="w-full text-center">
                @csrf
                <button type="submit" class="uppercase hover:text-green-700 transition">LOGOUT</button>
            </form>
        @else
            <a href="{{ route('user.login') }}" @click="open=false" class="uppercase hover:text-green-700 transition">LOGIN</a>
            <a href="{{ route('user.register') }}" @click="open=false" class="uppercase hover:text-green-700 transition">REGISTER</a>
        @endauth

    </nav>

</header>
