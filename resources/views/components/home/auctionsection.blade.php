<section id="auctionSection" class="py-16 px-6 bg-white text-gray-900 overflow-x-hidden relative">

  <div id="auctionBox"
       class="max-w-6xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-10 opacity-0 translate-y-10">

    <div class="hidden lg:flex justify-center lg:justify-start w-full lg:w-1/2">
      <img src="{{ asset('assets/core/auction.svg') }}" alt="Online Auction"
           class="w-48 sm:w-56 md:w-64 lg:w-72 object-contain ml-20">
    </div>

    <div id="textContainer"
         class="flex flex-col items-center lg:items-start text-center lg:text-left w-full lg:w-1/2 space-y-6 opacity-0">
      <h2 class="text-3xl md:text-4xl font-bold uppercase text-gray-800">Online Auction</h2>

      <div class="flex justify-center w-full lg:hidden">
        <img src="{{ asset('assets/core/auction.svg') }}" alt="Online Auction"
             class="w-48 sm:w-56 md:w-64 object-contain">
      </div>

      <div class="space-y-4 text-sm sm:text-xl leading-relaxed fade-text">
        <p>Auctions are conducted every Wednesday and Saturday 9.30 am onwards. To perform auctions we introduced a user-friendly app — <span>CARDAMOM AUCTION.COM</span>, which is available in the iOS App Store & Google Play Store.</p>

        <p>A time period of 1.5 minutes is allowed to every lot. One of the main advantages of our system is profile mapping. These scientifically labelled data can make your task easier.</p>

        <p>A 100 gram sample is analysed carefully for its liter weight, moisture content, grade, color & rejection types and is recorded with each 100 gram sample.</p>
      </div>
    </div>
  </div>

  <div class="mt-20 max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-center gap-10">

    <div class="card-container w-full md:w-1/2 h-72 cursor-pointer" data-card="buying">
      <div class="card-content hover-flip">
        <div class="card-front bg-[#38b549] rounded-[30px] flex flex-col items-center justify-center text-white shadow-lg">
          <img src="{{ asset('assets/core/buying.png') }}" class="w-24 md:w-28 mb-4 object-contain">
          <h3 class="text-2xl font-bold uppercase">Buying</h3>
        </div>
        <div class="card-back bg-[#38b549] rounded-[30px] flex flex-col items-center justify-center px-6 text-center text-white shadow-lg">
          <h3 class="text-2xl font-bold uppercase mb-3">Buying</h3>
          <p class="text-sm sm:text-base leading-relaxed">You get maximum 1.5 minute to negotiate with a lot. There is an auto bid button in each lot number to place your bid and have an option to increase up to RS 100 from the current rate.</p>
        </div>
      </div>
    </div>

    <div class="card-container w-full md:w-1/2 h-72 cursor-pointer" data-card="selling">
      <div class="card-content hover-flip">
        <div class="card-front bg-[#38b549] rounded-[30px] flex flex-col items-center justify-center text-white shadow-lg">
          <img src="{{ asset('assets/core/selling.png') }}" class="w-24 md:w-28 mb-4 object-contain">
          <h3 class="text-2xl font-bold uppercase">Selling</h3>
        </div>
        <div class="card-back bg-[#38b549] rounded-[30px] flex flex-col items-center justify-center px-6 text-center text-white shadow-lg">
          <h3 class="text-2xl font-bold uppercase mb-3">Selling</h3>
          <p class="text-sm sm:text-base leading-relaxed">We gather a number of traders in a single, transparent platform to perform cardamom trading rather than going to many shops to buy/sell cardamom.
             It provides an opportunity to see the product by many people and negotiate the price. We sell the goods only after getting confirmation from the sellers.
             We are responsible for the goods that are sold through our platform.</p>
        </div>
      </div>
    </div>

  </div>

</section>

<style>
.translate-y-10 { transform: translateY(40px); }
.card-container { perspective: 1000px; position: relative; }
.card-content { width: 100%; height: 100%; transform-style: preserve-3d; transition: transform 1.5s ease; position: relative; }
.card-content.is-flipped { transform: rotateY(180deg); }
.card-front, .card-back { position: absolute; width: 100%; height: 100%; backface-visibility: hidden; border-radius: 30px; overflow: hidden; }
.card-back { transform: rotateY(180deg); }
.fade-text p span { transition: color 0.5s ease; }
.card-container:hover { transform: translateY(-5px); transition: 0.3s ease; }

.card-container:hover .card-content {
  transform: rotateY(180deg);
}

</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<script>
gsap.registerPlugin(ScrollTrigger);

const auctionBox = document.getElementById("auctionBox");
const textContainer = document.getElementById("textContainer");

gsap.to(auctionBox, { opacity: 1, y: 0, duration: 2, ease: "power3.out", scrollTrigger: { trigger: auctionBox, start: "top 85%" } });
gsap.to(textContainer, { opacity: 1, duration: 1.2, ease: "power3.out", scrollTrigger: { trigger: textContainer, start: "top 80%" } });

const paragraphs = textContainer.querySelectorAll(".fade-text p");
paragraphs.forEach(p => {
  const words = p.textContent.split(" ");
  p.textContent = "";
  words.forEach(word => {
    const span = document.createElement("span");
    span.textContent = word + " ";
    span.style.color = "#9ca3af";
    p.appendChild(span);
  });
  gsap.to(p.querySelectorAll("span"), {
    color: "#3b3d3b",
    stagger: 0.05,
    scrollTrigger: { trigger: p, start: "top 80%", end: "bottom 70%", scrub: true }
  });
});

let activeCard = null;
document.querySelectorAll(".card-container").forEach(card => {
  card.addEventListener("click", () => {
    const cardContent = card.querySelector(".card-content");
    if (activeCard && activeCard !== cardContent) activeCard.classList.remove("is-flipped");
    cardContent.classList.toggle("is-flipped");
    activeCard = cardContent.classList.contains("is-flipped") ? cardContent : null;
  });
});
</script>
