<section class="py-16 px-6 md:px-12 lg:px-24 bg-white text-gray-800 flex flex-col items-center text-center md:text-left">
    <h2 class="text-3xl md:text-4xl font-semibold mb-10 border-b-2 border-gray-600 pb-2 animate-fadeIn">
        Contact Us!
    </h2>

    <div class="flex flex-col md:flex-row items-center md:items-start justify-center md:justify-between gap-8 w-full max-w-4xl">
        <div class="flex flex-col gap-6 w-full md:w-1/2 animate-slideUp">
            <div class="flex items-center gap-4 justify-center md:justify-start">
                <div class="bg-green-600 text-white w-10 h-10 flex items-center justify-center rounded-full">
                    <i class="fa-solid fa-location-dot text-lg"></i>
                </div>
                <div class="text-gray-700">
                    <p class="font-semibold">Kerala State Warehousing Corporation</p>
                    <p class="text-sm">Vandammedu, Kerala 685551, India</p>
                </div>
            </div>

            <div class="flex items-center gap-4 justify-center md:justify-start">
                <div class="bg-green-600 text-white w-10 h-10 flex items-center justify-center rounded-full">
                    <i class="fa-solid fa-envelope text-lg"></i>
                </div>
                <div class="text-gray-700">
                    <p class="font-semibold">info@cardamomauction.com</p>
                </div>
            </div>
        </div>

        <div class="w-full md:w-1/2 h-[250px] sm:h-[300px] md:h-[350px] rounded-lg overflow-hidden shadow-md border border-gray-300 animate-zoomIn">
            <iframe class="w-full h-full" src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d15714.825543580628!2d77.1557912711624!3d9.726780939953995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1730452500000!5m2!1sen!2sin" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>
<style scoped>
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.animate-fadeIn {
  animation: fadeIn 1.2s ease forwards;
}

@keyframes slideUp {
  from {
    opacity: 0;
    transform: translateY(40px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
.animate-slideUp {
  animation: slideUp 1.4s ease-out forwards;
}

@keyframes zoomIn {
  from {
    opacity: 0;
    transform: scale(0.9);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}
.animate-zoomIn {
  animation: zoomIn 1.5s ease-out forwards;
}
</style>
    