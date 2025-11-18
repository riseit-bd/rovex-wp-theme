document.addEventListener('DOMContentLoaded', function() {
    const productCarousels = document.querySelectorAll('.product-carousel');
    productCarousels.forEach(carousel => {
        const swiper = new Swiper(carousel, {
            // Optional parameters
            slidesPerView: 4,
            spaceBetween: 30,
            loop: true,

            // If we need pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });

    const heroSliders = document.querySelectorAll('.hero-slider');
    heroSliders.forEach(slider => {
        const swiper = new Swiper(slider, {
            // Optional parameters
            loop: true,

            // If we need pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });

    const testimonialsSliders = document.querySelectorAll('.testimonials-slider');
    testimonialsSliders.forEach(slider => {
        const swiper = new Swiper(slider, {
            // Optional parameters
            loop: true,

            // If we need pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });
});
