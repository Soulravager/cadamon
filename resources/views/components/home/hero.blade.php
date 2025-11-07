<section class="relative bg-[#009c95] text-white overflow-hidden min-h-[40vh] flex items-center">
    <div class="container mx-auto flex flex-col lg:flex-row items-center justify-between gap-6 px-4 lg:px-12 py-3">

        <div class="flex flex-col text-left items-start space-y-1 lg:w-1/2">
            <h2 class="text-3xl sm:text-5xl font-light tracking-wide">INDIA’S</h2>
            <h1 class="text-5xl sm:text-6xl md:text-7xl font-extrabold leading-tight">
                FIRST & LARGEST
            </h1>
            <p class="text-xl sm:text-4xl font-light leading-relaxed max-w-lg">
                Online Cardamom Auction Trading Platform
            </p>

            <div class="flex flex-row items-center gap-5 mt-6 pt-5">
                <a href="https://play.google.com/store/apps/details?id=com.CardamomAuction.cad_mobile&pcampaignid=pcampaignidMKT-Other-global-all-co-prtnr-py-PartBadge-Mar2515-1" class="transition hover:scale-110">
                    <img src="{{ asset('assets/core/GoogleStore.svg') }}" alt="Google Play" class="h-12 sm:h-14">
                </a>
                <a href="https://apps.apple.com/us/app/cardamom-auction/id1553410114?platform=ipad" class="transition hover:scale-110">
                    <img src="{{ asset('assets/core/AppleStore.svg') }}" alt="App Store" class="h-12 sm:h-14">
                </a>
            </div>
        </div>

        <div class="relative flex justify-center w-full lg:w-1/2">
            <img src="{{ asset('assets/core/HeroBg1.png') }}" alt="Hero Image"
                class="w-80 sm:w-96 md:w-[460px] lg:w-[520px] xl:w-[560px] object-contain animate-fadeInUp">
        </div>

    </div>
</section>

<style>
@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(40px) scale(0.95);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}
.animate-fadeInUp {
  animation: fadeInUp 1.2s ease-out forwards;
}
</style>
