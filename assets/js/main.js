(function () {
  'use strict';

  /* ---- Font size controls (ADA: 200% resize support) ---- */
  const FONT_KEY = 'dos-font-scale';
  const MIN_SCALE = 0.85;
  const MAX_SCALE = 1.30;
  const STEP = 0.05;
  let currentScale = parseFloat(localStorage.getItem(FONT_KEY)) || 1;

  function applyFontScale() {
    document.documentElement.style.fontSize = (currentScale * 100) + '%';
    localStorage.setItem(FONT_KEY, currentScale.toFixed(2));
  }

  function changeFont(delta) {
    currentScale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, currentScale + delta));
    applyFontScale();
  }

  document.getElementById('font-increase')?.addEventListener('click', () => changeFont(STEP));
  document.getElementById('font-decrease')?.addEventListener('click', () => changeFont(-STEP));
  document.getElementById('font-reset')?.addEventListener('click', () => { currentScale = 1; applyFontScale(); });

  applyFontScale();

  /* ---- Smooth scroll for in-page anchors ---- */
  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
      }
    });
  });

  /* ---- Contact form: client-side validation feedback (server-side is authoritative) ---- */
  const contactForm = document.getElementById('dos-contact-form');
  if (contactForm) {
    contactForm.addEventListener('submit', function (e) {
      if (!contactForm.checkValidity()) {
        e.preventDefault();
        contactForm.classList.add('was-validated');
      }
    });
  }
})();