lucide.createIcons();

// Initialize Swiper
const swiper = new Swiper('.productSwiper', {
    slidesPerView: 2,
    spaceBetween: 12,
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    breakpoints: {
        640:  { slidesPerView: 2, spaceBetween: 16 },
        768:  { slidesPerView: 3, spaceBetween: 20 },
        1024: { slidesPerView: 4, spaceBetween: 24 },
        1280: { slidesPerView: 4, spaceBetween: 28 },
    }
});

// Tab Switching Logic
function switchTab(gender) {
    const container = document.getElementById('product-container');
    const btns = document.querySelectorAll('.tab-btn');

    btns.forEach(btn => btn.classList.remove('active'));
    document.getElementById('tab-' + gender).classList.add('active');

    let html = '';
    products[gender].forEach(item => {
        let badgeHtml = '';
        if (item.old_price) {
            const pct = Math.round((1 - item.price / item.old_price) * 100);
            badgeHtml = `<span class="bs-badge bg-[#b91c1c] text-white">SAVE ${pct}%</span>`;
        } else if (item.label) {
            badgeHtml = `<span class="bs-badge bg-[#111] text-white">${item.label.toUpperCase()}</span>`;
        }

        const oldPrice = item.old_price
            ? `<span class="text-xs text-gray-400 line-through">$${item.old_price.toLocaleString()}</span>`
            : '';

        html += `
        <div class="swiper-slide">
            <div class="bs-card group cursor-pointer bg-[#f4f4f4]">
                <div class="relative overflow-hidden aspect-square flex items-center justify-center p-2 md:p-4">
                    ${badgeHtml}
                    <img src="${item.image}" alt="${item.name}"
                         class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105">
                </div>
                <div class="bs-card-info text-center px-4 pb-6 pt-5 bg-white">
                    <h4 class="text-sm font-medium text-gray-800 mb-2 tracking-wide">${item.name}</h4>
                    <div class="flex items-center justify-center gap-3">
                        <span class="text-sm font-semibold text-[#C5A059]">$${item.price.toLocaleString()}</span>
                        ${oldPrice}
                    </div>
                    <button class="bs-add-btn mt-4 w-full bg-[#111] text-white py-3 text-[10px] uppercase tracking-[0.2em] opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0">
                        Add to Cart
                    </button>
                </div>
            </div>
        </div>`;
    });

    container.innerHTML = html;
    swiper.update();
}