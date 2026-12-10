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
  
  <!-- Bottom Copyright & Contact Bar -->
  <div class="border-top" style="border-color: rgba(255,255,255,0.1) !important;">
    <div class="container py-3">
      <div class="row align-items-center g-3">
        
        <!-- Copyright -->
        <div class="col-md-6 text-center text-md-start">
          <p class="dos-footer-text small mb-0">
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
          </p>
        </div>
        
        <!-- Contact Icons & Links -->
        <div class="col-md-6 text-center text-md-end">
          <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-md-end align-items-center gap-3">
            
            <!-- Email -->
            <a href="mailto:contact@digitaloxsolution.com" class="d-flex align-items-center gap-2 text-decoration-none transition-all">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--dos-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
              </svg>
              <span class="text-white small fw-medium hover-green">contact@digitaloxsolution.com</span>
            </a>

            <!-- Phone -->
            <a href="tel:+18322782592" class="d-flex align-items-center gap-2 text-decoration-none transition-all">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--dos-btn-primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
              </svg>
              <span class="text-white small fw-medium hover-green">+1 (832) 278-2592</span>
            </a>
            
          </div>
        </div>
        
      </div>
    </div>
  </div>
</footer>

<!-- Bootstrap JS (ONLY LOADED ONCE, hash corrected) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" 
        crossorigin="anonymous" defer></script>

<!-- Project JS -->
<script src="<?= asset('assets/js/theme.js') ?>" defer></script>
<script src="<?= asset('assets/js/main.js') ?>" defer></script>
<script src="<?= asset('assets/js/background.js') ?>" defer></script>
</body>
</html>