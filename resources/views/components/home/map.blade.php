<section class="relative bg-white text-gray-800 py-16 px-6 md:px-12 lg:px-20 overflow-hidden">

    <div class="absolute inset-0 opacity-25 animate-gradientMove bg-gradient-to-r from-green-200 via-white to-green-200"></div>

    <div class="relative z-10 max-w-6xl mx-auto text-center">

        <h2 class="text-3xl md:text-4xl font-bold uppercase mb-4 animate-fadeIn">
            Visit Our Warehouse
        </h2>

        <p class="text-gray-700 font-medium mb-10 text-sm sm:text-lg max-w-2xl mx-auto animate-fadeIn delay-200">
            Our
            <span class="text-green-800 font-semibold">State Warehouse</span> is located in Vandammedu, Kerala —
            surrounded by nature and easily accessible from all major routes.
        </p>

        <div class="relative w-full overflow-hidden rounded-2xl border-4 border-green-600 shadow-xl animate-fadeUp">
            <iframe
                class="w-full h-[350px] sm:h-[450px] md:h-[550px] rounded-xl animate-mapZoom"
                src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d15714.825543580628!2d77.1557912711624!3d9.726780939953995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2sin!4v1730452500000!5m2!1sen!2sin"
                style="border: 0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="mt-8">
            <a
                href="https://maps.google.com/?q=9.726780939953995,77.1557912711624"
                target="_blank"
                class="inline-block bg-[#025910] text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:bg-green-700 hover:shadow-lg transition-all duration-300 animate-fadeIn delay-400">
                Open in Google Maps
            </a>
        </div>

    </div>
</section>

<style>
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.animate-gradientMove { background-size: 200% 200%; animation: gradientMove 10s ease infinite; }

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn { animation: fadeIn 1s ease forwards; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeUp { animation: fadeUp 1.2s ease forwards; }

@keyframes mapZoom {
    0% { transform: scale(1.05); opacity: 0.7; }
    100% { transform: scale(1); opacity: 1; }
}
.animate-mapZoom { animation: mapZoom 2.5s ease-out forwards; }
</style>
