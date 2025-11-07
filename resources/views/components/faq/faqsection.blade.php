<section class="py-16 px-6 md:px-12 lg:px-20 bg-gray-100 text-gray-900 overflow-hidden" id="faqSection">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-bold">Frequently Asked Questions</h2>
        <p class="text-gray-600 mt-2">
            Get to know more about Cardamom Auction.com
        </p>
    </div>

    @php
        $faqs = [
            [
                'title' => 'What is the objective of the company?',
                'message' => "Our objective is into 'Organizing Information About the Value and Market Of Green Cardamom produced in India and making it accessible to everyone'.",
                'video' => null
            ],
            [
                'title' => 'What is profile mapping?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat laborum modi, at ad quod doloribus perferendis nulla dolorem ipsam esse.',
                'video' => null
            ],
            [
                'title' => 'What are the informations that we get from profile mapping?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quo consequuntur quos velit modi in? Adipisci eveniet explicabo molestiae laboriosam veritatis?',
                'video' => null
            ],
            [
                'title' => 'How to buy and sell?',
                'message' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero nam nostrum dignissimos totam consequatur voluptas sunt quae laudantium ullam consectetur.',
                'video' => null
            ],
            [
                'title' => 'How to use the App?',
                'message' => null,
                'video' => 'https://www.youtube.com/embed/y-KicubgMLE?autoplay=1&mute=1'
            ],
            [
                'title' => 'How to read and understand data in mobile application?',
                'message' => 'Connecting farmers and traders through workshops, webinars, and events.',
                'video' => null
            ],
            [
                'title' => 'What are Cardamom Auction.com Services?',
                'message' => 'Conducting in-depth research to uncover the potential of the Green Cardamom market.',
                'video' => null
            ],
            [
                'title' => 'What are Cardamom Auction.com Unique Features?',
                'message' => 'Leveraging modern technology to provide real-time insights and updates.',
                'video' => null
            ],
            [
                'title' => 'What about Cardamom Auction.com Team?',
                'message' => 'Collaborating with agricultural experts and trade bodies for mutual growth.',
                'video' => null
            ],
            [
                'title' => 'What are the documents needed to be a buyer in Cardamom Auction.com?',
                'message' => 'Expanding to global markets while ensuring value for Indian farmers.',
                'video' => null
            ],
            [
                'title' => 'What are the cardamom qualities available in wholesale and retail manner?',
                'message' => 'We value your feedback to improve our services continually.',
                'video' => null
            ],
        ];
    @endphp

    <div class="hidden md:block max-w-6xl mx-auto mb-11">
        <div class="grid grid-cols-4 grid-rows-2 gap-5 mb-8">
            <div class="faq-tile col-span-2 row-span-2 bg-white hover:bg-green-50 p-8 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 opacity-0 translate-y-12">
                <div>
                    <h3 class="font-semibold text-3xl mb-6">
                        {{ $faqs[0]['title'] }}
                    </h3>
                    <p class="text-lg text-gray-700 leading-relaxed mb-6">
                        {{ $faqs[0]['message'] }}
                    </p>
                </div>
                <button onclick="openFaqModal(0)" class="bg-green-700 hover:bg-green-600 text-white text-sm px-4 py-2 rounded-md w-fit transition-colors">
                    Read more
                </button>
            </div>

            @foreach(array_slice($faqs, 1, 4) as $index => $faq)
                <div class="faq-tile bg-white hover:bg-green-50 p-6 rounded-xl shadow-md flex items-center justify-center text-center transition-all duration-300 cursor-pointer opacity-0 translate-y-12"
                     onclick="openFaqModal({{ $index + 1 }})">
                    <h3 class="font-semibold text-base leading-snug">{{ $faq['title'] }}</h3>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-3 gap-5">
            @foreach(array_slice($faqs, 5) as $index => $faq)
                <div class="faq-tile bg-white hover:bg-green-50 p-6 rounded-xl shadow-md flex items-center justify-center text-center transition-all duration-300 cursor-pointer opacity-0 translate-y-12"
                     onclick="openFaqModal({{ $index + 5 }})">
                    <h3 class="font-semibold text-base leading-snug">{{ $faq['title'] }}</h3>
                </div>
            @endforeach
        </div>
    </div>

    <div class="block md:hidden max-w-lg mx-auto space-y-2">
        @foreach($faqs as $index => $faq)
            <div class="border border-gray-300 rounded-md bg-white shadow-sm faq-accordion">
                <button class="w-full flex justify-between items-center px-4 py-3 font-medium text-gray-800 hover:bg-gray-50 transition-colors"
                        onclick="toggleFaqAccordion({{ $index }})">
                    {{ $faq['title'] }}
                    <i class="fa-solid fa-chevron-down transition-transform duration-300" id="faq-icon-{{ $index }}"></i>
                </button>

                <div id="faq-content-{{ $index }}" class="faq-content hidden">
                    <div class="bg-green-700 text-white px-4 py-3">
                        @if(isset($faq['video']) && $faq['video'])
                            <div class="aspect-video">
                                <iframe class="w-full h-full rounded-md"
                                        src="{{ $faq['video'] }}"
                                        frameborder="0"
                                        allow="autoplay; encrypted-media"
                                        allowfullscreen>
                                </iframe>
                            </div>
                        @else
                            <p>{{ $faq['message'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div id="faqModal" class=" flex fixed inset-0 bg-black/50  items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg p-6 md:p-10 w-[90%] sm:w-[70%] md:w-[50%] lg:w-[40%] shadow-lg relative modal-content">
            <button class="absolute top-3 right-3 text-gray-500 hover:text-gray-800" onclick="closeFaqModal()">
                <i class="fa-solid fa-xmark text-2xl"></i>
            </button>

            <h3 id="modalTitle" class="text-2xl font-bold mb-4 text-green-800"></h3>

            <div id="modalVideo" class="aspect-video rounded-md overflow-hidden hidden">
                <iframe id="modalVideoFrame"
                        frameborder="0"
                        allow="autoplay; encrypted-media"
                        allowfullscreen
                        class="w-full h-full">
                </iframe>
            </div>

            <p id="modalMessage" class="text-gray-700 leading-relaxed"></p>
        </div>
    </div>
</section>

<style>
    .faq-tile {
        min-height: 230px;
        transform-origin: center bottom;
    }
    
    @media (min-width: 1024px) {
        .faq-tile {
            min-height: 260px;
        }
    }

    .faq-tile:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 1;
            max-height: 500px;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            max-height: 0;
            transform: translateY(-10px);
        }
    }

    .faq-content.show {
        display: block;
        animation: slideDown 0.4s ease forwards;
    }

    .faq-content.hide {
        animation: slideUp 0.3s ease forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .modal-content.show {
        animation: fadeIn 0.3s ease-out forwards;
    }

    @keyframes tileReveal {
        from {
            opacity: 0;
            transform: translateY(50px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .faq-tile.animate-in {
        animation: tileReveal 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
   
    const faqs = @json($faqs);
    let currentOpenAccordion = null;

    const faqTiles = document.querySelectorAll('.faq-tile');
    
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const tileObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.classList.add('animate-in');
                }, index * 100);
                
                tileObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    faqTiles.forEach(tile => {
        tileObserver.observe(tile);
    });

    window.toggleFaqAccordion = function(index) {
        const content = document.getElementById(`faq-content-${index}`);
        const icon = document.getElementById(`faq-icon-${index}`);
        
        if (currentOpenAccordion !== null && currentOpenAccordion !== index) {
            const prevContent = document.getElementById(`faq-content-${currentOpenAccordion}`);
            const prevIcon = document.getElementById(`faq-icon-${currentOpenAccordion}`);
            
            prevContent.classList.remove('show');
            prevContent.classList.add('hide');
            prevIcon.classList.remove('fa-chevron-up');
            prevIcon.classList.add('fa-chevron-down');
            
            setTimeout(() => {
                prevContent.classList.add('hidden');
                prevContent.classList.remove('hide');
            }, 300);
        }
        
        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            content.classList.add('show');
            icon.classList.remove('fa-chevron-down');
            icon.classList.add('fa-chevron-up');
            currentOpenAccordion = index;
        } else {
            content.classList.remove('show');
            content.classList.add('hide');
            icon.classList.remove('fa-chevron-up');
            icon.classList.add('fa-chevron-down');
            
            setTimeout(() => {
                content.classList.add('hidden');
                content.classList.remove('hide');
            }, 300);
            
            currentOpenAccordion = null;
        }
    };

    window.openFaqModal = function(index) {
        const modal = document.getElementById('faqModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalMessage = document.getElementById('modalMessage');
        const modalVideo = document.getElementById('modalVideo');
        const modalVideoFrame = document.getElementById('modalVideoFrame');
        const modalContent = modal.querySelector('.modal-content');
        
        const faq = faqs[index];
        
        modalTitle.textContent = faq.title;
        
        if (faq.video) {
            modalVideo.classList.remove('hidden');
            modalMessage.classList.add('hidden');
            modalVideoFrame.src = faq.video;
        } else {
            modalVideo.classList.add('hidden');
            modalMessage.classList.remove('hidden');
            modalMessage.textContent = faq.message;
        }
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            modalContent.classList.add('show');
        }, 10);
    };

    window.closeFaqModal = function() {
        const modal = document.getElementById('faqModal');
        const modalContent = modal.querySelector('.modal-content');
        const modalVideoFrame = document.getElementById('modalVideoFrame');
        
        modalContent.classList.remove('show');
        setTimeout(() => {
            modal.classList.add('hidden');
            
            modalVideoFrame.src = '';
        }, 300);
    };

    document.getElementById('faqModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeFaqModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeFaqModal();
        }
    });
});
</script>