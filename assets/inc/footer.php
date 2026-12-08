<footer class="dos-footer" role="contentinfo">
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <h2 class="h5 dos-footer-heading"><?= e(SITE_NAME) ?></h2>
        <p class="dos-footer-text small mb-3">
          HIPAA-compliant medical billing and full revenue cycle management for U.S. healthcare practices.
          From credentialing to collections — accurate, transparent, and reliable.
        </p>
        <div class="d-flex flex-wrap gap-2">
          <span class="badge dos-trust-badge">HIPAA Compliant</span>
          <span class="badge dos-trust-badge">99.5% First-Pass</span>
          <span class="badge dos-trust-badge">CPC / CCS Coders</span>
        </div>
      </div>

      <div class="col-6 col-lg-2">
        <h3 class="h6 dos-footer-heading">Company</h3>
        <ul class="list-unstyled dos-footer-links small">
          <li><a href="<?= SITE_URL ?>/pages/about.php">About Us</a></li>
          <li><a href="<?= SITE_URL ?>/pages/services.php">Services</a></li>
          <li><a href="<?= SITE_URL ?>/pages/contact.php">Contact</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-3">
        <h3 class="h6 dos-footer-heading">Services</h3>
        <ul class="list-unstyled dos-footer-links small">
          <li><a href="<?= SITE_URL ?>/pages/services.php#credentialing">Credentialing</a></li>
          <li><a href="<?= SITE_URL ?>/pages/services.php#coding">Medical Coding</a></li>
          <li><a href="<?= SITE_URL ?>/pages/services.php#denials">Denial Management</a></li>
          <li><a href="<?= SITE_URL ?>/pages/services.php#ar">AR Follow-Up</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h3 class="h6 dos-footer-heading">Compliance & Trust</h3>
        <p class="dos-footer-text small mb-2">
          We do not collect PHI through this website. Any clinical or billing data exchange occurs
          through encrypted, BAA-covered channels.
        </p>
        <p class="dos-footer-text small mb-0">
          &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap JS (deferred) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous" defer></script>

<!-- Project JS -->
<script src="<?= asset('assets/js/theme.js') ?>" defer></script>
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
</body>
</html>