document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('jobsCarousel');

    if (!carousel) {
        return;
    }

    const items = Array.from(carousel.querySelectorAll('.carousel-item'));
    const prevButton = document.getElementById('carouselPrev');
    const nextButton = document.getElementById('carouselNext');
    const dots = Array.from(document.querySelectorAll('.carousel-dot'));

    let currentIndex = 1; // El del centro al cargar: Contabilidad

    function updateCarousel() {
        const total = items.length;

        items.forEach(item => {
            item.classList.remove('is-prev', 'is-active', 'is-next', 'is-hidden');
        });

        const prevIndex = (currentIndex - 1 + total) % total;
        const nextIndex = (currentIndex + 1) % total;

        items[prevIndex].classList.add('is-prev');
        items[currentIndex].classList.add('is-active');
        items[nextIndex].classList.add('is-next');

        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    prevButton.addEventListener('click', function () {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        updateCarousel();
    });

    nextButton.addEventListener('click', function () {
        currentIndex = (currentIndex + 1) % items.length;
        updateCarousel();
    });

    dots.forEach(dot => {
        dot.addEventListener('click', function () {
            currentIndex = parseInt(this.dataset.index, 10);
            updateCarousel();
        });
    });

    updateCarousel();
});