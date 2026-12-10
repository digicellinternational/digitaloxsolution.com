(function () {
  'use strict';

  const STORAGE_KEY = 'dos-theme';
  const root = document.documentElement;
  const toggle = document.getElementById('theme-toggle');

  // Apply the theme to the HTML tag and update the toggle button accessibility
  function applyTheme(theme) {
    root.setAttribute('data-theme', theme);
    if (toggle) {
      const isDark = theme === 'dark';
      toggle.setAttribute('aria-pressed', String(isDark));
      toggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    }
  }

  // Get the theme: stored preference, or default to 'dark'
  function getPreferredTheme() {
    const stored = localStorage.getItem(STORAGE_KEY);
    if (stored === 'light' || stored === 'dark') return stored;
    
    // Force dark mode as the default for new visitors
    return 'dark'; 
  }

  // Initialise the theme on page load
  applyTheme(getPreferredTheme());

  // Handle the toggle button click
  if (toggle) {
    toggle.addEventListener('click', function () {
      const current = root.getAttribute('data-theme');
      const next = current === 'dark' ? 'light' : 'dark';
      applyTheme(next);
      localStorage.setItem(STORAGE_KEY, next);
    });
  }

  // Note: The system preference listener was removed 
  // to ensure Dark Mode remains the true default for all new visitors.
})();