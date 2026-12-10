<?php
// sections/services.php
?>
<section class="dos-section dos-section-alt" aria-labelledby="home-services-heading">
  <div class="container">
    
    <!-- Section Header -->
    <div class="row align-items-end mb-5">
      <div class="col-lg-8">
        <span class="badge dos-trust-badge mb-3">Our Expertise</span>
        <h2 id="home-services-heading" class="display-6 fw-bold mb-0">
          Comprehensive Business Solutions
        </h2>
        <p class="dos-text-secondary mt-3 mb-0" style="max-width: 600px;">
          From medical billing to digital growth, we provide the specialized support your healthcare practice needs to thrive in a competitive landscape.
        </p>
      </div>
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
        <a href="<?= SITE_URL ?>/pages/services.php" class="btn dos-btn-outline d-inline-flex align-items-center gap-2">
          <span>View All Services</span>
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="5" y1="12" x2="19" y2="12"></line>
            <polyline points="12 5 19 12 12 19"></polyline>
          </svg>
        </a>
      </div>
    </div>
    
    <!-- Services Grid (2x2 Layout) -->
    <div class="row g-4">
      
      <!-- Service 1: Medical Billing -->
      <div class="col-md-6">
        <div class="dos-card h-100 p-4 p-lg-5 position-relative overflow-hidden service-card">
          <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </div>
          </div>
          <h3 class="h4 mb-3">Medical Billing Services</h3>
          <p class="dos-text-secondary mb-4">
            End-to-end revenue cycle management. We handle accurate claim generation, electronic submission, and aggressive payer follow-up to ensure a 99.5% first-pass acceptance rate and maximum reimbursement.
          </p>
          <ul class="list-unstyled dos-text-secondary small mb-0">
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Claims Processing</li>
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Denial Management</li>
            <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> AR Recovery</li>
          </ul>
        </div>
      </div>

      <!-- Service 2: Credentialing & Licensing -->
      <div class="col-md-6">
        <div class="dos-card h-100 p-4 p-lg-5 position-relative overflow-hidden service-card">
          <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
            </div>
          </div>
          <h3 class="h4 mb-3">Credentialing & Licensing</h3>
          <p class="dos-text-secondary mb-4">
            We navigate the complex web of payer enrollment and state licensing. From initial applications to re-credentialing, we ensure your providers are fully credentialed and billable without delays.
          </p>
          <ul class="list-unstyled dos-text-secondary small mb-0">
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Payer Enrollment</li>
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> State Licensing</li>
            <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> CAQH Management</li>
          </ul>
        </div>
      </div>

      <!-- Service 3: Virtual Assistance -->
      <div class="col-md-6">
        <div class="dos-card h-100 p-4 p-lg-5 position-relative overflow-hidden service-card">
          <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
          </div>
          <h3 class="h4 mb-3">Virtual Assistance Services</h3>
          <p class="dos-text-secondary mb-4">
            Free up your front desk and clinical staff. Our professional virtual assistants handle appointment scheduling, patient intake, insurance verification, and administrative tasks seamlessly.
          </p>
          <ul class="list-unstyled dos-text-secondary small mb-0">
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Patient Scheduling</li>
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Insurance Verification</li>
            <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> Front Desk Support</li>
          </ul>
        </div>
      </div>

      <!-- Service 4: Digital Marketing -->
      <div class="col-md-6">
        <div class="dos-card h-100 p-4 p-lg-5 position-relative overflow-hidden service-card">
          <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 64px; height: 64px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
            </div>
          </div>
          <h3 class="h4 mb-3">Digital Marketing Services</h3>
          <p class="dos-text-secondary mb-4">
            Grow your patient base and enhance your online reputation. We provide healthcare-focused SEO, social media management, and local listing optimization to connect you with more patients.
          </p>
          <ul class="list-unstyled dos-text-secondary small mb-0">
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Healthcare SEO</li>
            <li class="mb-2 d-flex align-items-center gap-2"><span class="text-success">✓</span> Social Media Management</li>
            <li class="d-flex align-items-center gap-2"><span class="text-success">✓</span> Reputation Management</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>