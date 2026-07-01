document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.main-navbar');
        if (window.scrollY > 50) {
            navbar.style.padding = '10px 0';
            navbar.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
        } else {
            navbar.style.padding = '15px 0';
            navbar.style.boxShadow = 'none';
        }
    });

    // Success Message Alert
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('status') === 'success') {
        alert('Registration Successful! Our team will contact you soon.');
    }
    // Initialize Hero Carousel to auto-slide
    const heroCarouselElement = document.querySelector('#heroCarousel');
    if (heroCarouselElement && typeof bootstrap !== 'undefined') {
        const carousel = new bootstrap.Carousel(heroCarouselElement, {
            interval: 3000,
            pause: false,
            ride: 'carousel'
        });
        carousel.cycle();
    }
});
