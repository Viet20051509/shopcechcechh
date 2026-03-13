document.addEventListener('DOMContentLoaded', function () {
  const carousel = document.querySelector('.carousel');
  if (!carousel) return;

  const track = carousel.querySelector('.carousel-track');
  const slides = Array.from(track.children);
  const prevBtn = carousel.querySelector('.carousel-btn.prev');
  const nextBtn = carousel.querySelector('.carousel-btn.next');
  const dotsContainer = carousel.querySelector('.carousel-dots');
  let currentIndex = 0;
  let timer = null;

  function createDots() {
    slides.forEach((s, i) => {
      const d = document.createElement('button');
      d.className = 'carousel-dot' + (i === 0 ? ' active' : '');
      d.dataset.index = i;
      d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      dotsContainer.appendChild(d);
    });
  }

  function update() {
    // Use percentage translation because each slide is full-width
    track.style.transform = `translateX(${-(currentIndex * 100)}%)`;
    const dots = dotsContainer.querySelectorAll('.carousel-dot');
    dots.forEach(d => d.classList.toggle('active', Number(d.dataset.index) === currentIndex));
  }

  function next() { currentIndex = (currentIndex + 1) % slides.length; update(); }
  function prev() { currentIndex = (currentIndex - 1 + slides.length) % slides.length; update(); }

  prevBtn.addEventListener('click', () => { prev(); resetTimer(); });
  nextBtn.addEventListener('click', () => { next(); resetTimer(); });

  dotsContainer.addEventListener('click', (e) => {
    if (e.target && e.target.classList.contains('carousel-dot')) {
      currentIndex = Number(e.target.dataset.index);
      update();
      resetTimer();
    }
  });

  function resetTimer() {
    if (timer) clearInterval(timer);
    timer = setInterval(next, 3000);
  }

  createDots();
  update();
  timer = setInterval(next, 3000);

  carousel.addEventListener('mouseenter', () => { if (timer) clearInterval(timer); });
  carousel.addEventListener('mouseleave', () => { resetTimer(); });
});
