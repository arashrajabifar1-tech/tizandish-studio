(() => {
  const button = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#nav');

  if (button && nav) {
    button.addEventListener('click', () => {
      const open = button.getAttribute('aria-expanded') === 'true';
      button.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('open', !open);
    });

    nav.addEventListener('click', (event) => {
      if (event.target instanceof HTMLAnchorElement) {
        button.setAttribute('aria-expanded', 'false');
        nav.classList.remove('open');
      }
    });
  }

  const year = document.querySelector('#year');
  if (year) year.textContent = String(new Date().getFullYear());

  const search = document.querySelector('[data-library-search]');
  const filterButtons = [...document.querySelectorAll('[data-library-filter]')];
  const cards = [...document.querySelectorAll('[data-library-card]')];
  const count = document.querySelector('[data-library-count]');
  const empty = document.querySelector('[data-library-empty]');

  if (search && cards.length) {
    let activeCategory = 'all';

    const normalize = (value) => value
      .toLocaleLowerCase('fa')
      .replace(/[يى]/g, 'ی')
      .replace(/ك/g, 'ک')
      .normalize('NFKC')
      .trim();

    const applyFilters = () => {
      const query = normalize(search.value);
      let visible = 0;

      cards.forEach((card) => {
        const matchesText = normalize(card.dataset.search || '').includes(query);
        const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
        const show = matchesText && matchesCategory;
        card.hidden = !show;
        if (show) visible += 1;
      });

      if (count) count.textContent = `${visible} منبع`;
      if (empty) empty.hidden = visible !== 0;
    };

    search.addEventListener('input', applyFilters);
    filterButtons.forEach((filterButton) => {
      filterButton.addEventListener('click', () => {
        activeCategory = filterButton.dataset.libraryFilter || 'all';
        filterButtons.forEach((item) => {
          const active = item === filterButton;
          item.classList.toggle('active', active);
          item.setAttribute('aria-pressed', String(active));
        });
        applyFilters();
      });
    });
    applyFilters();
  }
})();
