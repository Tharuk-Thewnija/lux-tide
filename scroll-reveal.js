/**
 * Scroll Reveal Functionality
 * Handles intersection observer for fade-up effects.
 */
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
                observer.unobserve(entry.target);
            }
        });
    }, { 
        threshold: 0.12, 
        rootMargin: "0px 0px -40px 0px" 
    });

    const revealSelectors = [
        '.split-card',
        '.trust-strip > div', // Adjusted for index.php structure
        '.promo-banner > *',
        '.mc-card',
        '.footer-top > *'
    ];

    revealSelectors.forEach(selector => {
        document.querySelectorAll(selector).forEach((el, i) => {
            el.classList.add('fade-up');
            el.style.transitionDelay = `${i * 0.08}s`;
            observer.observe(el);
        });
    });
});