<?php
// Expects $active_page to be set by the calling page (e.g., 'home', 'about', 'services', 'contact')
$active_page = $active_page ?? 'home';
?>
<header class="dos-navbar sticky-top" role="banner">
  <nav class="navbar navbar-expand-lg container" aria-label="Primary navigation">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= SITE_URL ?>/index.php">
      <!-- Logo: preserve brand colors in BOTH themes -->
      <img src="<?= asset('assets/images/logo.svg') ?>" alt="<?= e(SITE_NAME) ?> logo" height="48" class="dos-logo">
      <span class="brand-text d-none d-sm-inline"><?= e(SITE_NAME) ?></span>
    </a>

    <div class="d-flex align-items-center gap-2 order-lg-3 ms-auto ms-lg-0">
      <!-- Font size controls (ADA: text resizing) -->
      <div class="dos-font-controls btn-group" role="group" aria-label="Text size controls">
        <button type="button" class="btn btn-outline-secondary btn-sm" id="font-decrease" aria-label="Decrease text size">A−</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="font-reset" aria-label="Reset text size">A</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" id="font-increase" aria-label="Increase text size">A+</button>
      </div>

      <!-- Theme toggle -->
      <button type="button" class="btn btn-outline-secondary btn-sm dos-theme-toggle" id="theme-toggle"
              aria-label="Switch to dark mode" aria-pressed="false">
        <span class="theme-icon-sun" aria-hidden="true">☀</span>
        <span class="theme-icon-moon d-none" aria-hidden="true">☾</span>
      </button>

      <!-- Mobile menu toggle -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#dosNav"
              aria-controls="dosNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <div class="collapse navbar-collapse order-lg-2" id="dosNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-1">
        <li class="nav-item">
          <a class="nav-link <?= $active_page === 'home' ? 'active' : '' ?>" href="<?= SITE_URL ?>/index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active_page === 'about' ? 'active' : '' ?>" href="<?= SITE_URL ?>/pages/about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active_page === 'services' ? 'active' : '' ?>" href="<?= SITE_URL ?>/pages/services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active_page === 'contact' ? 'active' : '' ?>" href="<?= SITE_URL ?>/pages/contact.php">Contact</a>
        </li>
        <li class="nav-item ms-lg-3">
          <a class="btn dos-btn-primary btn-sm" href="<?= SITE_URL ?>/pages/contact.php">Free AR Analysis</a>
        </li>
      </ul>
    </div>
  </nav>
</header>