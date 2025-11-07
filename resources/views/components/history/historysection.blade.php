<section class="relative flex items-center justify-center text-white min-h-[80vh] sm:min-h-[90vh] bg-cover bg-center overflow-hidden" style="background-image: url('/backgroundimage/historybackground.png')">

    <div class="absolute inset-0 bg-green-900/40"></div>


    <div class="relative z-10 container mx-auto flex flex-col items-start justify-center text-left px-6 md:px-12 lg:px-20 space-y-3 animate-fadeSlide">
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-semibold leading-snug tracking-wide max-w-2xl">
            INDIA'S FIRST & LARGEST
        </h1>
        <p class="text-xl sm:text-2xl md:text-3xl font-medium leading-snug tracking-wide max-w-2xl">
            ONLINE CARDAMOM AUCTION<br />
            TRADING PLATFORM.
        </p>
    </div>


    <div class="absolute inset-0 bg-linear-to-tr from-green-700/20 via-transparent to-transparent animate-gradientMove"></div>
</section>


<style scoped>
    @keyframes fadeSlide {
        0% {
            opacity: 0;
            transform: translateY(40px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeSlide {
        animation: fadeSlide 1.8s ease-out forwards;
    }

    @keyframes gradientMove {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }

    .animate-gradientMove {
        background-size: 200% 200%;
        animation: gradientMove 12s ease infinite;
    }
</style>
