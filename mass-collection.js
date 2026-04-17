/**
 * Mass Collection — Tab Filter
 * Reads the embedded `massCollection` JS array (output by PHP) and
 * re-renders the #mc-grid whenever a tab is clicked.
 */

const MC_TABS = ['featured', 'new_arrivals', 'bestseller', 'on_sale'];

function mcSwitchTab(tab) {
    // ── Active tab styling ──────────────────────────────────────────
    MC_TABS.forEach(t => {
        const btn = document.getElementById('mc-tab-' + t);
        if (btn) btn.classList.toggle('active', t === tab);
    });

    // ── Filter products ─────────────────────────────────────────────
    const items = massCollection.filter(p => p.tab === tab);
    const grid  = document.getElementById('mc-grid');
    if (!grid) return;

    // ── Build cards ─────────────────────────────────────────────────
    grid.innerHTML = items.map(p => {
        const tags    = p.tags.join(', ');
        const badgeHtml = p.old_price
            ? `<span class="mc-badge">SAVE ${Math.round((1 - p.price / p.old_price) * 100)}%</span>`
            : '';
        const oldHtml   = p.old_price
            ? `<span class="text-gray-600 text-xs line-through">$${p.old_price.toFixed(2)}</span>`
            : '';

        return `
        <div class="mc-card group cursor-pointer bg-[#f4f4f4]">
            <div class="relative overflow-hidden aspect-square flex items-center justify-center p-4 md:p-6 bg-gray-100">
                ${badgeHtml}
                <img src="${p.image}"
                     alt="${p.name}"
                     class="w-full h-full object-contain transition-transform duration-700 group-hover:scale-105 drop-shadow-lg">
            </div>
            <div class="p-4 text-center">
                <p class="text-[10px] text-gray-500 mb-1.5 tracking-widest uppercase">${tags}</p>
                <h4 class="text-gray-800 text-sm font-medium mb-3 leading-snug">${p.name}</h4>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-[#C5A059] text-sm font-semibold">$${p.price.toFixed(2)}</span>
                    ${oldHtml}
                </div>
            </div>
        </div>`;
    }).join('');

    // ── Entrance animation ──────────────────────────────────────────
    grid.querySelectorAll('.mc-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        card.style.transition = `opacity 0.35s ease ${i * 40}ms, transform 0.35s ease ${i * 40}ms`;
        requestAnimationFrame(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        });
    });
}

// Trigger entrance animation on first load
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('mc-grid');
    if (!grid) return;
    grid.querySelectorAll('.mc-card').forEach((card, i) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(16px)';
        card.style.transition = `opacity 0.4s ease ${i * 50}ms, transform 0.4s ease ${i * 50}ms`;
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    });
});
