document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('.carousel');
    const track = carousel.querySelector('.carousel-track');
    const slides = Array.from(carousel.querySelectorAll('.carousel-slide'));
    const indicators = Array.from(carousel.querySelectorAll('.carousel-indicator'));
    const prevBtn = carousel.querySelector('.prev');
    const nextBtn = carousel.querySelector('.next');

    let currentIndex = 0;
    let autoSlideInterval;
    const slideCount = slides.length;
    const slideDuration = 5000; // 5 секунд

    function initCarousel() {
        updateCarousel();
        startAutoSlide();

        prevBtn.addEventListener('click', prevSlide);
        nextBtn.addEventListener('click', nextSlide);

        indicators.forEach(indicator => {
            indicator.addEventListener('click', function () {
                goToSlide(parseInt(this.dataset.index));
            });
        });

        carousel.addEventListener('mouseenter', pauseAutoSlide);
        carousel.addEventListener('mouseleave', startAutoSlide);
    }

    function updateCarousel() {
        track.style.transform = `translateX(-${currentIndex * 100}%)`;

        indicators.forEach((indicator, index) => {
            indicator.classList.remove('active');
            indicator.querySelector('::after'); // убрать возможное зависание анимации
        });

        if (indicators[currentIndex]) {
            indicators[currentIndex].classList.add('active');
        }
    }


    function goToSlide(index) {
        currentIndex = (index + slideCount) % slideCount;
        updateCarousel();
        resetAutoSlide();
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, slideDuration);
    }

    function pauseAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    function resetAutoSlide() {
        pauseAutoSlide();
        startAutoSlide();
    }

    initCarousel();
});