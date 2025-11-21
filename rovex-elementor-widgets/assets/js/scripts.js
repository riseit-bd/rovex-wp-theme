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

// Animated Counters
const animatedCounters = document.querySelectorAll('.animated-counter');
const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const el = entry.target;
            const startingNumber = parseInt(el.dataset.startingNumber);
            const endingNumber = parseInt(el.dataset.endingNumber);
            const duration = parseInt(el.dataset.duration);
            const numberEl = el.querySelector('.animated-counter-number');
            let currentNumber = startingNumber;
            const increment = (endingNumber - startingNumber) / (duration / 16);

            const interval = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= endingNumber) {
                    currentNumber = endingNumber;
                    clearInterval(interval);
                }
                numberEl.textContent = Math.round(currentNumber);
            }, 16);

            observer.unobserve(el);
        }
    });
});

animatedCounters.forEach(counter => {
    observer.observe(counter);
});

// Gallery
const galleries = document.querySelectorAll('.gallery-wrapper');
galleries.forEach(gallery => {
    const grid = gallery.querySelector('.gallery-grid');
    const iso = new Isotope(grid, {
        itemSelector: '.gallery-item',
        layoutMode: 'fitRows'
    });

    const filters = gallery.querySelector('.gallery-filters');
    if (filters) {
        filters.addEventListener('click', function (event) {
            if (!event.target.matches('a')) {
                return;
            }
            const filterValue = event.target.getAttribute('data-filter');
            iso.arrange({
                filter: filterValue
            });
        });
    }
});
