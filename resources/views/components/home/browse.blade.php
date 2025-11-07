<section class="bg-[#3c3c3c] text-lime-400 py-10 overflow-x-hidden">
    <div class="container mx-auto flex flex-row items-start justify-center gap-16 md:gap-28 px-6">
      
            <div
            onclick="scrollToSection('auctionSection')"
            class="group flex flex-col items-center justify-between text-center cursor-pointer transition-transform duration-300 hover:-translate-y-2 w-28 sm:w-32 md:w-36"
            >
                <img src="{{ asset('assets/core/online-auction.svg') }}" class="w-16 sm:w-20 md:w-20 mb-4">
                <div class="h-10 flex items-center justify-center px-1 text-center">
                <h4 class="font-semibold uppercase text-xs sm:text-base md:text-lg text-lime-500 leading-tight hover:text-green-500">
                    Online Auctions
                </h4>
                </div>
                <img src="{{ asset('assets/core/downbtn.svg') }}" class="w-8 sm:w-10 md:w-10 mt-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-lime-400/40 rounded-full">
            </div>

            <div onclick="scrollToSection('wholesaleSection')"
            class="group flex flex-col items-center justify-between text-center cursor-pointer transition-transform duration-300 hover:-translate-y-2 w-28 sm:w-32 md:w-36">

                <img src="{{ asset('assets/core/wholesale.svg') }}" class="w-16 sm:w-20 md:w-20 mb-4">

                <div class="h-10 flex items-center justify-center px-1 text-center">
                <h4 class="font-semibold uppercase text-xs sm:text-base md:text-lg text-lime-500 leading-tight hover:text-green-500">
                    Wholesale
                </h4>
                </div>

                <img src="{{ asset('assets/core/downbtn.svg') }}" class="w-8 sm:w-10 md:w-10 mt-4 group-hover:scale-110 transition rounded-full"/>
            </div>

        <div onclick="scrollToSection('retailSection')"
            class="group flex flex-col items-center justify-between text-center cursor-pointer transition-transform duration-300 hover:-translate-y-2 w-28 sm:w-32 md:w-36">
            <img src="{{ asset('assets/core/retail.svg') }}" alt="Retail" class="w-16 sm:w-20 md:w-20 mb-4">
            <div class="h-10 flex items-center justify-center px-1 text-center">
                <h4 class="font-semibold uppercase text-xs sm:text-base md:text-lg text-lime-500 leading-tight hover:text-green-500">
                    Retail
                </h4>
            </div>
            <img src="{{ asset('assets/core/downbtn.svg') }}" alt="Down Button"
                 class="w-8 sm:w-10 md:w-10 mt-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-lime-400/40 rounded-full">
        </div>

    </div>
</section>

<script>
function scrollToSection(id) {
    const el = document.getElementById(id);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth' });
    }
}


</script>
