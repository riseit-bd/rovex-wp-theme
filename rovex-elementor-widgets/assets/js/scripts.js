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
                el: carousel.querySelector('.swiper-pagination'),
                clickable: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: carousel.querySelector('.swiper-button-next'),
                prevEl: carousel.querySelector('.swiper-button-prev'),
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
                el: slider.querySelector('.swiper-pagination'),
                clickable: true,
            },

            // Navigation arrows
            navigation: {
                nextEl: slider.querySelector('.swiper-button-next'),
                prevEl: slider.querySelector('.swiper-button-prev'),
            },
        });
    });

    const testimonialsSliders = document.querySelectorAll('.testimonials-slider');
    testimonialsSliders.forEach(slider => {
        const swiper = new Swiper(slider, {
            loop: true,
            pagination: {
                el: slider.querySelector('.swiper-pagination'),
                clickable: true,
            },
            navigation: {
                nextEl: slider.querySelector('.swiper-button-next'),
                prevEl: slider.querySelector('.swiper-button-prev'),
            },
        });
    });
});
