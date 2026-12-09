<footer class="dos-footer" role="contentinfo">
  <div class="container py-5">
    <div class="row g-4">
      
      <!-- Column 1: Company Info -->
      <div class="col-lg-4 col-md-6">
        <h2 class="h5 dos-footer-heading mb-3"><?= e(SITE_NAME) ?></h2>
        <p class="dos-footer-text small mb-3">
          HIPAA-compliant medical billing, credentialing, virtual assistance, and digital marketing for U.S. healthcare practices. Accurate, transparent, and reliable.
        </p>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <span class="badge dos-trust-badge">HIPAA Compliant</span>
          <span class="badge dos-trust-badge">99.5% First-Pass</span>
          <span class="badge dos-trust-badge">CPC / CCS Coders</span>
        </div>
      </div>

      <!-- Column 2: Quick Links -->
      <div class="col-lg-2 col-md-6 col-6">
        <h3 class="h6 dos-footer-heading mb-3">Quick Links</h3>
        <ul class="list-unstyled dos-footer-links small">
          <li class="mb-2"><a href="<?= SITE_URL ?>/">Home</a></li>
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/about">About Us</a></li>
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/services">Services</a></li>
          <li><a href="<?= SITE_URL ?>/pages/contact">Contact Us</a></li>
        </ul>
      </div>

      <!-- Column 3: Our Services -->
      <div class="col-lg-3 col-md-6 col-6">
        <h3 class="h6 dos-footer-heading mb-3">Our Services</h3>
        <ul class="list-unstyled dos-footer-links small">
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/services">Medical Billing</a></li>
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/services">Credentialing & Licensing</a></li>
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/services">Virtual Assistance</a></li>
          <li><a href="<?= SITE_URL ?>/pages/services">Digital Marketing</a></li>
        </ul>
      </div>

      <!-- Column 4: Compliance & Legal -->
      <div class="col-lg-3 col-md-6">
        <h3 class="h6 dos-footer-heading mb-3">Legal & Compliance</h3>
        <ul class="list-unstyled dos-footer-links small mb-3">
          <li class="mb-2"><a href="<?= SITE_URL ?>/pages/privacy-policy">Privacy Policy</a></li>
          <li><a href="<?= SITE_URL ?>/pages/terms-and-conditions">Terms & Conditions</a></li>
        </ul>
        <p class="dos-footer-text small mb-0" style="font-size: 0.8rem; opacity: 0.8;">
          We do not collect PHI through this website. Clinical and billing data exchanges occur strictly through encrypted, BAA-covered channels.
        </p>
      </div>
      
    </div>
  </div>
  
  <!-- Bottom Copyright Bar -->
  <div class="border-top" style="border-color: rgba(255,255,255,0.1) !important;">
    <div class="container py-3">
      <div class="row align-items-center">
        <div class="col-md-6 text-center text-md-start">
          <p class="dos-footer-text small mb-0">
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
          </p>
        </div>
        <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
          <p class="dos-footer-text small mb-0">
            Built with <span class="text-danger">♥</span> for U.S. Healthcare Providers.
          </p>
        </div>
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
<script src="<?= asset('assets/js/background.js') ?>" defer></script>
</body>
</html>