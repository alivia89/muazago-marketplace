(() => {
  const hero = document.querySelector('[data-hero-slider]');

  if (hero) {
    const slides = Array.from(hero.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(hero.querySelectorAll('[data-hero-dot]'));
    const previous = hero.querySelector('[data-hero-prev]');
    const next = hero.querySelector('[data-hero-next]');
    let activeIndex = 0;
    let timer;

    const showSlide = (index) => {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, slideIndex) => {
        slide.classList.toggle('is-active', slideIndex === activeIndex);
        slide.setAttribute('aria-hidden', slideIndex === activeIndex ? 'false' : 'true');
      });
      dots.forEach((dot, dotIndex) => {
        dot.classList.toggle('is-active', dotIndex === activeIndex);
        dot.setAttribute('aria-pressed', dotIndex === activeIndex ? 'true' : 'false');
      });
    };

    const restartTimer = () => {
      window.clearInterval(timer);
      timer = window.setInterval(() => showSlide(activeIndex + 1), 6500);
    };

    previous?.addEventListener('click', () => {
      showSlide(activeIndex - 1);
      restartTimer();
    });
    next?.addEventListener('click', () => {
      showSlide(activeIndex + 1);
      restartTimer();
    });
    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        showSlide(Number(dot.dataset.heroDot || 0));
        restartTimer();
      });
    });
    hero.addEventListener('mouseenter', () => window.clearInterval(timer));
    hero.addEventListener('mouseleave', restartTimer);
    showSlide(0);
    restartTimer();
  }

  const filterButtons = Array.from(document.querySelectorAll('[data-product-filter]'));
  const arrivalCards = Array.from(document.querySelectorAll('[data-arrivals-grid] .mz-product-card'));

  filterButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const selectedFilter = button.dataset.productFilter || 'all';
      filterButtons.forEach((item) => item.classList.toggle('is-active', item === button));

      arrivalCards.forEach((card) => {
        const matches = selectedFilter === 'all' || card.dataset.productCategory === selectedFilter;
        card.classList.toggle('is-filtered-out', !matches);
      });
    });
  });

  document.querySelectorAll('[data-more-like-this]').forEach((button) => {
    button.addEventListener('click', () => {
      const category = button.dataset.moreLikeThis || '';
      const matchingCards = arrivalCards.filter((card) => card.dataset.productCategory === category);
      const canFilter = matchingCards.length > 0;

      arrivalCards.forEach((card) => {
        card.classList.toggle('is-filtered-out', canFilter && card.dataset.productCategory !== category);
      });

      filterButtons.forEach((filterButton) => {
        filterButton.classList.toggle(
          'is-active',
          canFilter ? filterButton.dataset.productFilter === category : filterButton.dataset.productFilter === 'all'
        );
      });

      document.querySelector('#new-arrivals')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });
})();
