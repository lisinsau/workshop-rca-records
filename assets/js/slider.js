document.addEventListener("DOMContentLoaded", function() {

  const slides = document.querySelectorAll('.slide');
  const dotsContainer = document.querySelector('.slider-dots');

  if (slides.length && dotsContainer) {

    let currentSlide = 0;

    slides.forEach((_, index) => {
        const dot = document.createElement('button');

        if (index === 0) {
            dot.classList.add('active');
            slides[0].classList.add('active');
        }

        dot.addEventListener('click', () => {
            goToSlide(index);
        });

        dotsContainer.appendChild(dot);
    });

    const dots = dotsContainer.querySelectorAll('button');

    function goToSlide(index) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');

        currentSlide = index;

        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    setInterval(() => {
      let next = currentSlide + 1;

      if (next >= slides.length) {
          next = 0;
      }

      goToSlide(next);
    }, 6000);
  }
});