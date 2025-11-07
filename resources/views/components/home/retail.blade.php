<section id="retailSection" class="bg-[#006f3c] text-white py-16 px-6 md:px-12 lg:px-20 overflow-hidden">

    <div class="max-w-6xl mx-auto flex flex-col items-center text-center">

        <h2 class="text-3xl md:text-4xl font-bold uppercase mb-4">Retail</h2>

        <p class="bg-yellow-300 text-gray-900 font-semibold text-sm sm:text-base px-6 py-2 rounded mb-3 inline-block">
            Cardamom packets available in 1 KG, 5 KG, 50 KG quantities.
        </p>

        <p class="font-semibold text-white/90 mb-8 text-sm sm:text-base max-w-2xl">
            We also provide cardamom graded as Pan, Joint Seed, and Single Seed in desired quantities.
        </p>

        <div id="retailQualities" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mb-12">
            @php
                $qualities = [
                    '8.5mm+', '8mm+', '7.5-8.5mm', '7.5mm+',
                    '7-8mm', '6.5mm-7.5mm', '6-7mm', '5.5-6.5mm',
                    'Pan', 'Joint Seed & Single Seeds'
                ];
            @endphp

            @foreach($qualities as $quality)
                <div class="quality-card bg-yellow-300 text-gray-900 font-semibold py-2 px-4 rounded-sm 
                            hover:bg-yellow-400 transition opacity-0 translate-y-4">
                    {{ $quality }}
                </div>
            @endforeach
        </div>

        <div class="relative w-full flex items-center justify-center">

            <button id="retailPrevBtn" 
                class="absolute -left-4 md:-left-10 top-1/2 -translate-y-1/2 z-20 border border-white text-white 
                w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/20">
                <i class="fa fa-chevron-left"></i>
            </button>

            <div class="overflow-hidden w-[80%] sm:w-[95%]">
                <div id="retailTrack" class="flex transition-transform duration-700 ease-in-out">

                    @php
                        $images = [
                            'retailProducts/1.png',
                            'retailProducts/2.png',
                            'retailProducts/3.png',
                            'retailProducts/4.png',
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

            <button id="retailNextBtn" 
                class="absolute -right-4 md:-right-10 top-1/2 -translate-y-1/2 z-20 border border-white text-white 
                w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full bg-white/5 hover:bg-white/20">
                <i class="fa fa-chevron-right"></i>
            </button>

        </div>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById("retailTrack");
    const nextButton = document.getElementById("retailNextBtn");
    const prevButton = document.getElementById("retailPrevBtn");

    const originalImageCount = {{ count($images) }}; 
    const totalSlides = {{ count($extended) }};  

    let retailIndex = originalImageCount; 
    let isTransitioning = false;

    const slideWidthPercentage = 100 / totalSlides;

    function updateRetailCarousel(useTransition = true) {
        if (useTransition) {
            track.style.transition = 'transform 700ms ease-in-out';
        } else {
            track.style.transition = 'none';
        }
        track.style.transform = `translateX(-${retailIndex * slideWidthPercentage}%)`;
    }

    function nextRetailSlide() {
        if (isTransitioning) return;
        isTransitioning = true;
        retailIndex++;
        updateRetailCarousel();
    }

    function prevRetailSlide() {
        if (isTransitioning) return;
        isTransitioning = true;
        retailIndex--;
        updateRetailCarousel();
    }

 
    let scrollTimeout;
    function handleMouseWheel(event) {
      
        event.preventDefault();

        
        if (event.deltaY > 0) {
           
            nextRetailSlide();
        } else {
            
            prevRetailSlide();
        }

        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            isTransitioning = false;
        }, 700); 
    }

    track.addEventListener('wheel', handleMouseWheel, { passive: false });

    updateRetailCarousel(false);

    nextButton.addEventListener('click', nextRetailSlide);
    prevButton.addEventListener('click', prevRetailSlide);

    track.addEventListener('transitionend', () => {
        isTransitioning = false;

        if (retailIndex >= originalImageCount * 2) {
            retailIndex = originalImageCount;
            updateRetailCarousel(false);
        }

        if (retailIndex < originalImageCount) {
            retailIndex = originalImageCount * 2 - 1;
            updateRetailCarousel(false);
        }
    });

    const qualityCards = document.querySelectorAll('#retailQualities .quality-card');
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
    observer.observe(document.getElementById('retailQualities'));
});
</script>
