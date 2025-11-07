<section id="wholesaleSection" class="bg-[#3c3c3c] text-white py-16 px-6 md:px-12 lg:px-20 overflow-hidden relative">

    <div class="max-w-6xl mx-auto flex flex-col items-center text-center">

        <h2 class="text-3xl md:text-4xl font-bold uppercase mb-2">Wholesale</h2>

        <p class="text-green-500 font-semibold mb-8 text-sm sm:text-base">
            Cardamom can also be bought in a wholesale manner with the below qualities:
        </p>

        <div id="qualitiesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mb-12">
            @php
                $qualities = [
                    '8.5mm+', '8mm+', '7.5-8.5mm', '7.5mm+', '7-8mm',
                    '6.5mm-7.5mm', '6-7mm', '5.5-6.5mm', 'Pan',
                    'Joint Seed & Single Seeds'
                ];
            @endphp

            @foreach($qualities as $quality)
                <div class="quality-card bg-yellow-300 text-gray-900 font-semibold py-2 px-4 rounded-sm 
                            text-center hover:bg-yellow-400 transition opacity-0 translate-y-4">
                    {{ $quality }}
                </div>
            @endforeach
        </div>

        <div class="relative w-full flex items-center justify-center">

            <button id="wholesalePrevBtn"
                class="absolute -left-4 md:-left-10 top-1/2 -translate-y-1/2 z-20 border border-white text-white 
                w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/20 transition-opacity">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="overflow-hidden w-[80%] sm:w-[95%]">
                <div id="wholesaleTrack" class="flex transition-transform duration-700 ease-in-out">

                    @php
                        $images = [
                            'wholesaleProducts/1.png',
                            'wholesaleProducts/2.png',
                            'wholesaleProducts/3.png',
                            'wholesaleProducts/4.png',
                        ];
                        $extended = array_merge($images, $images, $images);
                    @endphp

                    @foreach($extended as $img)
                        <div class="shrink-0 px-2 sm:px-3 w-full md:w-1/3 lg:w-1/4">
                            <div class="bg-white rounded-xl shadow-md p-3 flex items-center justify-center hover:scale-[1.04] transition">
                                <img src="{{ asset($img) }}" class="rounded-lg object-cover w-full h-40 sm:h-48 md:h-52" />
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            <button id="wholesaleNextBtn"
                class="absolute -right-4 md:-right-10 top-1/2 -translate-y-1/2 z-20 border border-white text-white 
                w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/20 transition-opacity">
                <i class="fa fa-chevron-right"></i>
            </button>

        </div>

    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById("wholesaleTrack");
    const nextButton = document.getElementById("wholesaleNextBtn");
    const prevButton = document.getElementById("wholesalePrevBtn");
    
    const originalImageCount = {{ count($images) }}; 
    const totalSlides = {{ count($extended) }};   

    let wholesaleIndex = originalImageCount; 
    let isTransitioning = false;

    const slideWidthPercentage = 100 / totalSlides;

    function updateWholesaleCarousel(useTransition = true) {
        if (useTransition) {
            track.style.transition = 'transform 700ms ease-in-out';
        } else {
            track.style.transition = 'none';
        }
        track.style.transform = `translateX(-${wholesaleIndex * slideWidthPercentage}%)`;
    }

    function nextWholesaleSlide() {
        if (isTransitioning) return;
        isTransitioning = true;
        wholesaleIndex++;
        updateWholesaleCarousel();
    }

    function prevWholesaleSlide() {
        if (isTransitioning) return;
        isTransitioning = true;
        wholesaleIndex--;
        updateWholesaleCarousel();
    }

    let scrollTimeout;
    function handleMouseWheel(event) {
        event.preventDefault();

        if (event.deltaY > 0) {
            nextWholesaleSlide();
        } else {
            prevWholesaleSlide();
        }
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            isTransitioning = false;
        }, 700); 
    }

    track.addEventListener('wheel', handleMouseWheel, { passive: false });

    updateWholesaleCarousel(false);

  
    nextButton.addEventListener('click', nextWholesaleSlide);
    prevButton.addEventListener('click', prevWholesaleSlide);

    track.addEventListener('transitionend', () => {
        isTransitioning = false;

        if (wholesaleIndex >= originalImageCount * 2) {
            wholesaleIndex = originalImageCount;
            updateWholesaleCarousel(false);
        }

        if (wholesaleIndex < originalImageCount) {
            wholesaleIndex = originalImageCount * 2 - 1;
            updateWholesaleCarousel(false);
        }
    });

    const qualityCards = document.querySelectorAll('.quality-card');
    const observer = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            qualityCards.forEach((card, i) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 240 * i);
            });
            observer.disconnect();
        }
    });
    observer.observe(document.getElementById('qualitiesGrid'));
});
</script>
