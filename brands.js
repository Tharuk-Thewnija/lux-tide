/**
 * Brands Marquee Functionality
 * Handles cloning of brand items for a seamless infinite scroll.
 */
document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('brandsTrack');
    if (track) {
        const content = track.innerHTML;
        track.innerHTML = content + content; // Duplicate items for infinite effect
    }
});