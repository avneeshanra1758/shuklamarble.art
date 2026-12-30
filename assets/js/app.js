document.addEventListener('DOMContentLoaded', () => {
  initHeaderAndNav();
  initMobileSearch();
  initFooterAccordion();
  initHomeCatalogTabs();
  initImageLightbox();
  initCopyLinks();
  initConfirmDialogs();
  initScrollReveal();
});

function initHeaderAndNav() {
  const header = document.getElementById('siteHeader');
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('mainNav');
  const collectionDropdown = document.getElementById('collectionDropdown');

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 10);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  if (!toggle || !nav) return;

  const closeNav = () => {
    nav.classList.remove('is-open');
    toggle.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('nav-open');
  };

  toggle.addEventListener('click', () => {
    const isOpen = nav.classList.toggle('is-open');
    toggle.classList.toggle('is-open', isOpen);
    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    document.body.classList.toggle('nav-open', isOpen);

    // Close mobile search bar if open
    const searchBar = document.getElementById('mobileSearchBar');
    const searchBtn = document.getElementById('mobileSearchToggle');
    if (isOpen && searchBar && searchBar.classList.contains('is-open')) {
      searchBar.classList.remove('is-open');
      if (searchBtn) searchBtn.setAttribute('aria-expanded', 'false');
    }
  });

  // Mobile accordion toggle for Collection dropdown
  if (collectionDropdown) {
    const trigger = collectionDropdown.querySelector(':scope > a');
    if (trigger) {
      trigger.addEventListener('click', (e) => {
        if (window.matchMedia('(max-width: 980px)').matches) {
          if (!collectionDropdown.classList.contains('is-expanded')) {
            e.preventDefault();
            collectionDropdown.classList.add('is-expanded');
          }
        }
      });
    }
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeNav();
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 980) {
      closeNav();
      if (collectionDropdown) collectionDropdown.classList.remove('is-expanded');
    }
  });
}

function initMobileSearch() {
  const btn = document.getElementById('mobileSearchToggle');
  const bar = document.getElementById('mobileSearchBar');
  if (!btn || !bar) return;

  btn.addEventListener('click', () => {
    const isOpen = bar.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    if (isOpen) {
      const input = bar.querySelector('input[type="search"]');
      if (input) setTimeout(() => input.focus(), 50);

      // Close mobile nav if open
      const nav = document.getElementById('mainNav');
      const navToggle = document.getElementById('navToggle');
      if (nav && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        if (navToggle) {
          navToggle.classList.remove('is-open');
          navToggle.setAttribute('aria-expanded', 'false');
        }
        document.body.classList.remove('nav-open');
      }
    }
  });
}

function initFooterAccordion() {
  const panels = Array.from(document.querySelectorAll('[data-footer-acc]'));
  if (!panels.length) return;

  const mobileQuery = window.matchMedia('(max-width: 980px)');

  const syncPanels = () => {
    const isMobile = mobileQuery.matches;
    panels.forEach((panel) => {
      if (isMobile) {
        panel.removeAttribute('open');
      } else {
        panel.setAttribute('open', '');
      }
    });
  };

  syncPanels();

  if (typeof mobileQuery.addEventListener === 'function') {
    mobileQuery.addEventListener('change', syncPanels);
  } else if (typeof mobileQuery.addListener === 'function') {
    mobileQuery.addListener(syncPanels);
  }

  panels.forEach((panel) => {
    panel.addEventListener('toggle', () => {
      if (!mobileQuery.matches || !panel.open) return;
      panels.forEach((other) => {
        if (other !== panel) other.removeAttribute('open');
      });
    });
  });
}

function initHomeCatalogTabs() {
  const grid = document.getElementById('homeCatalogGrid');
  const tabs = Array.from(document.querySelectorAll('.catalog-tab[data-filter]'));
  const showMoreBtn = document.getElementById('homeShowMoreBtn');
  if (!grid || !tabs.length) return;

  const cards = Array.from(grid.querySelectorAll('.product-card'));
  const INITIAL_ALL_LIMIT = 12;
  let expandedAll = false;
  let activeFilter = 'all';

  const applyFilter = () => {
    let visibleCount = 0;
    let totalMatching = 0;

    cards.forEach((card) => {
      const cat = card.getAttribute('data-category') || '';
      const matches = activeFilter === 'all' || cat === activeFilter;
      if (matches) {
        totalMatching++;
        const shouldCollapse = activeFilter === 'all' && !expandedAll && totalMatching > INITIAL_ALL_LIMIT;
        card.classList.toggle('is-hidden', shouldCollapse);
        if (!shouldCollapse) visibleCount++;
      } else {
        card.classList.add('is-hidden');
      }
    });

    if (showMoreBtn) {
      if (activeFilter === 'all' && !expandedAll && totalMatching > INITIAL_ALL_LIMIT) {
        showMoreBtn.style.display = 'inline-flex';
        showMoreBtn.textContent = `Show All ${totalMatching} Statues (${totalMatching - visibleCount} more)`;
      } else {
        showMoreBtn.style.display = 'none';
      }
    }
  };

  tabs.forEach((tab) => {
    tab.addEventListener('click', () => {
      activeFilter = tab.getAttribute('data-filter') || 'all';
      tabs.forEach((t) => {
        const isCurrent = t === tab;
        t.classList.toggle('is-active', isCurrent);
        t.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
      });
      applyFilter();
    });
  });

  if (showMoreBtn) {
    showMoreBtn.addEventListener('click', () => {
      expandedAll = true;
      applyFilter();
    });
  }

  applyFilter();
}

function initImageLightbox() {
  const lightbox = document.getElementById('imageLightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const closeBtn = document.getElementById('lightboxClose');
  const triggers = document.querySelectorAll('[data-lightbox-src]');
  if (!lightbox || !lightboxImg || !triggers.length) return;

  const open = (src, alt) => {
    lightboxImg.src = src;
    lightboxImg.alt = alt || '';
    lightbox.classList.add('is-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  };

  const close = () => {
    lightbox.classList.remove('is-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  };

  triggers.forEach((el) => {
    el.addEventListener('click', () => {
      open(el.getAttribute('data-lightbox-src'), el.getAttribute('data-lightbox-alt'));
    });
    el.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        open(el.getAttribute('data-lightbox-src'), el.getAttribute('data-lightbox-alt'));
      }
    });
  });

  if (closeBtn) closeBtn.addEventListener('click', close);
  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) close();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && lightbox.classList.contains('is-open')) close();
  });
}

function initCopyLinks() {
  document.querySelectorAll('[data-copy-url]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const url = btn.getAttribute('data-copy-url') || window.location.href;
      const original = btn.textContent;
      try {
        if (navigator.clipboard && window.isSecureContext) {
          await navigator.clipboard.writeText(url);
        } else {
          const temp = document.createElement('input');
          temp.value = url;
          document.body.appendChild(temp);
          temp.select();
          document.execCommand('copy');
          document.body.removeChild(temp);
        }
        btn.textContent = 'Link Copied!';
        setTimeout(() => { btn.textContent = original; }, 2000);
      } catch {
        btn.textContent = 'Copy Failed';
        setTimeout(() => { btn.textContent = original; }, 1800);
      }
    });
  });
}

function initConfirmDialogs() {
  document.querySelectorAll('[data-confirm]').forEach((el) => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    });
  });
}

function initScrollReveal() {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (!('IntersectionObserver' in window)) return;

  document.documentElement.classList.add('js-reveal');

  const observer = new IntersectionObserver((entries, obs) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        obs.unobserve(entry.target);
      }
    });
  }, { rootMargin: '0px 0px -40px 0px', threshold: 0.05 });

  items.forEach((el) => observer.observe(el));

  // Safety fallback: ensure all elements become visible even if scroll observer misses
  setTimeout(() => {
    items.forEach((el) => el.classList.add('is-visible'));
  }, 1800);
}
