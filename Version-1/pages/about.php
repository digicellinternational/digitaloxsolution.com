<?php
// 1. SEO & Page Variables
$page_title = 'About Us — Digital Ox Solution LLC';
$page_desc  = 'Discover how Digital Ox Solution LLC transforms healthcare revenue cycles. We provide HIPAA-compliant medical billing, certified coding, and complete RCM solutions for U.S. practices.';
$active_page = 'about';

// Variable specifically for the breadcrumb component
$breadcrumb_title = 'About Us'; 

// 2. Include Header & Navbar
require_once __DIR__ . '/../assets/inc/header.php';
require_once __DIR__ . '/../assets/inc/navbar.php';
?>

<!-- Include the Breadcrumb Component -->
<?php require_once __DIR__ . '/../assets/inc/breadcrumb.php'; ?>

<main id="main-content" role="main" class="position-relative z-1">
  
  <!-- Hero Section -->
  <section class="dos-section dos-section-secondary text-center" aria-labelledby="about-hero-heading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <span class="badge dos-trust-badge mb-3">Who We Are</span>
          <h1 id="about-hero-heading" class="display-5 fw-bold mb-4">
            Precision Billing. <br class="d-none d-md-block"> Uncompromised Integrity.
          </h1>
          <p class="lead dos-text-secondary mb-0">
            At Digital Ox Solution LLC, we believe that healthcare providers should be focused on patient care, not chasing claim denials. We bridge the gap between clinical excellence and financial viability.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Mission Section -->
  <section class="dos-section" aria-labelledby="mission-heading">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <h2 id="mission-heading" class="mb-4">Our Mission</h2>
          <p class="dos-text-secondary mb-4">
            Our mission is simple: to maximize your practice's revenue while maintaining the highest standards of compliance and transparency. We understand the complexities of the U.S. healthcare system—from payer rule changes to ICD-10 updates.
          </p>
          <p class="dos-text-secondary mb-4">
            By combining certified medical coders with advanced revenue cycle technology, we eliminate bottlenecks, reduce days in A/R, and ensure you get paid accurately and on time.
          </p>
          
          <ul class="list-unstyled mt-4">
            <li class="d-flex align-items-start mb-3">
              <span class="text-success fs-5 me-3">✓</span>
              <div>
                <strong class="d-block">100% HIPAA-Compliant Workflows</strong>
                <span class="dos-text-secondary small">Your data is secured with enterprise-grade encryption and strict access controls.</span>
              </div>
            </li>
            <li class="d-flex align-items-start mb-3">
              <span class="text-success fs-5 me-3">✓</span>
              <div>
                <strong class="d-block">Certified Expertise</strong>
                <span class="dos-text-secondary small">Our team consists of AAPC and AHIMA certified coders (CPC, CCS, CPMA).</span>
              </div>
            </li>
            <li class="d-flex align-items-start">
              <span class="text-success fs-5 me-3">✓</span>
              <div>
                <strong class="d-block">No Long-Term Lock-in</strong>
                <span class="dos-text-secondary small">We earn your business month after month through measurable results.</span>
              </div>
            </li>
          </ul>
        </div>
        
        <!-- Stats Card -->
        <div class="col-lg-6">
          <div class="dos-card p-4 p-md-5 position-relative overflow-hidden">
            <!-- Decorative Background Gradient -->
            <div class="position-absolute top-0 end-0 p-3 opacity-25">
              <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="var(--dos-emerald)" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            </div>
            <h3 class="h5 mb-4 position-relative z-1">Our Impact by the Numbers</h3>
            <div class="row g-4 position-relative z-1">
              <div class="col-6">
                <h4 class="display-6 fw-bold mb-1" style="color: var(--dos-emerald);">99.5%</h4>
                <p class="small dos-text-secondary mb-0">First-Pass Claim Acceptance</p>
              </div>
              <div class="col-6">
                <h4 class="display-6 fw-bold mb-1" style="color: var(--dos-emerald);">24h</h4>
                <p class="small dos-text-secondary mb-0">Average Claim Turnaround</p>
              </div>
              <div class="col-6">
                <h4 class="display-6 fw-bold mb-1" style="color: var(--dos-emerald);">15+</h4>
                <p class="small dos-text-secondary mb-0">Medical Specialties Served</p>
              </div>
              <div class="col-6">
                <h4 class="display-6 fw-bold mb-1" style="color: var(--dos-emerald);">0</h4>
                <p class="small dos-text-secondary mb-0">HIPAA Breaches</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Core Values Section -->
  <section class="dos-section dos-section-alt" aria-labelledby="values-heading">
    <div class="container">
      <div class="text-center mb-5">
        <h2 id="values-heading" class="mb-3">The Core Values That Drive Us</h2>
        <p class="dos-text-secondary mx-auto" style="max-width: 600px;">We hold ourselves to international standards of excellence, ensuring your practice is always in safe hands.</p>
      </div>
      
      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="dos-card h-100 p-4 text-center">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3 class="h6 mb-2">Compliance First</h3>
            <p class="small dos-text-secondary mb-0">Strict adherence to HIPAA, OIG, and CMS guidelines.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="dos-card h-100 p-4 text-center">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
            </div>
            <h3 class="h6 mb-2">Speed & Efficiency</h3>
            <p class="small dos-text-secondary mb-0">Accelerating cash flow with rapid claim submission.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="dos-card h-100 p-4 text-center">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </div>
            <h3 class="h6 mb-2">Total Transparency</h3>
            <p class="small dos-text-secondary mb-0">Real-time reporting and clear, honest communication.</p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="dos-card h-100 p-4 text-center">
            <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 60px; height: 60px; background: rgba(13, 122, 58, 0.1); color: var(--dos-emerald);">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <h3 class="h6 mb-2">Dedicated Support</h3>
            <p class="small dos-text-secondary mb-0">A dedicated account manager for every medical practice.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Reusable CTA Section -->
  <?php require_once __DIR__ . '/../sections/cta.php'; ?>

</main>

<?php
// Include Footer
require_once __DIR__ . '/../assets/inc/footer.php';
?>