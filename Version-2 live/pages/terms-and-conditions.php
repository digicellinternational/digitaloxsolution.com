<?php
// 1. SEO & Page Variables
$page_title = 'Terms and Conditions — Digital Ox Solution LLC';
$page_desc  = 'Read the Terms and Conditions for using the Digital Ox Solution LLC website and services. Please review our policies regarding billing, credentialing, and digital marketing.';
$active_page = 'terms';
$breadcrumb_title = 'Terms & Conditions';

// 2. Include Header & Navbar
require_once __DIR__ . '/../assets/inc/header.php';
require_once __DIR__ . '/../assets/inc/navbar.php';
?>

<!-- Include the Breadcrumb Component -->
<?php require_once __DIR__ . '/../assets/inc/breadcrumb.php'; ?>

<main id="main-content" role="main" class="position-relative z-1">
  
  <!-- Hero Section -->
  <section class="dos-section dos-section-secondary text-center" aria-labelledby="terms-hero-heading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h1 id="terms-hero-heading" class="display-5 fw-bold mb-4">
            Terms and Conditions
          </h1>
          <p class="lead dos-text-secondary mb-0">
            Last Updated: <?= date('F d, Y') ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Content Section -->
  <section class="dos-section" aria-label="Terms and conditions content">
    <div class="container">
      <div class="row g-5">
        
        <!-- Sidebar Navigation (Sticky on Desktop) -->
        <div class="col-lg-3 d-none d-lg-block">
          <div class="dos-card p-4 position-sticky" style="top: 100px;">
            <h2 class="h6 mb-3 text-uppercase text-muted fw-bold">Table of Contents</h2>
            <nav class="nav flex-column nav-pills dos-legal-nav" aria-label="Terms navigation">
              <a class="nav-link" href="#agreement">1. Agreement to Terms</a>
              <a class="nav-link" href="#services">2. Services Provided</a>
              <a class="nav-link" href="#hipaa">3. HIPAA & Data Security</a>
              <a class="nav-link" href="#billing">4. Billing & Payments</a>
              <a class="nav-link" href="#liability">5. Limitation of Liability</a>
              <a class="nav-link" href="#termination">6. Termination</a>
              <a class="nav-link" href="#law">7. Governing Law</a>
            </nav>
          </div>
        </div>

        <!-- Main Text Content -->
        <div class="col-lg-9">
          <div class="dos-legal-content dos-text-secondary">
            
            <div id="agreement" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">1. Agreement to Terms</h2>
              <p>These Terms and Conditions constitute a legally binding agreement made between you, whether personally or on behalf of an entity ("you") and <strong>Digital Ox Solution LLC</strong> ("we," "us" or "our"), concerning your access to and use of the <a href="<?= SITE_URL ?>">digitaloxsolution.com</a> website as well as any other media form, media channel, mobile website or mobile application related, linked, or otherwise connected thereto (collectively, the "Site").</p>
              <p>You agree that by accessing the Site, you have read, understood, and agree to be bound by all of these Terms and Conditions. If you do not agree with all of these Terms and Conditions, then you are expressly prohibited from using the Site and you must discontinue use immediately.</p>
            </div>

            <div id="services" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">2. Services Provided</h2>
              <p>Digital Ox Solution LLC provides administrative and financial services to healthcare providers, including but not limited to Medical Billing, Credentialing & Licensing, Virtual Assistance, and Digital Marketing.</p>
              <p>While we strive for maximum accuracy and efficiency, specific service deliverables, pricing, and timelines are governed by separate Master Services Agreements (MSA) or Statements of Work (SOW) executed between Digital Ox Solution LLC and the client practice.</p>
            </div>

            <div id="hipaa" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">3. HIPAA & Data Security</h2>
              <p>We are committed to protecting the privacy and security of Protected Health Information (PHI). As a Business Associate, we strictly adhere to the Health Insurance Portability and Accountability Act (HIPAA) Security Rule and Privacy Rule.</p>
              <p><strong>Public Website Use:</strong> Please be advised that the public-facing portions of this website (including contact forms) are not intended for the transmission of PHI. You agree not to submit any patient-identifiable information through standard web forms or email. Secure transmission of PHI requires a signed Business Associate Agreement (BAA) and the use of our encrypted, HIPAA-compliant portal.</p>
            </div>

            <div id="billing" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">4. Billing & Payments</h2>
              <p>Unless otherwise agreed upon in a written contract, our services are billed on a percentage-of-collections basis or a flat monthly fee, as outlined in your specific proposal. Invoices are due upon receipt and must be paid according to the terms specified in the Service Agreement. Failure to pay may result in the suspension of services.</p>
            </div>

            <div id="liability" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">5. Limitation of Liability</h2>
              <p>In no event will Digital Ox Solution LLC, our directors, employees, or agents be liable to you or any third party for any direct, indirect, consequential, exemplary, incidental, special, or punitive damages, including lost profit, lost revenue, loss of data, or other damages arising from your use of the site or our services, even if we have been advised of the possibility of such damages.</p>
              <p>We do not guarantee specific financial results, as payer behavior, coding changes, and clinical documentation accuracy are subject to variables outside our direct control.</p>
            </div>

            <div id="termination" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">6. Termination</h2>
              <p>We reserve the right to terminate your access to the Site or our services at any time, without notice, for any reason, including but not limited to breach of these Terms. The termination of service agreements between Digital Ox Solution LLC and a client practice is governed by the specific termination clauses outlined in the executed Master Services Agreement.</p>
            </div>

            <div id="law" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">7. Governing Law</h2>
              <p>These Terms shall be governed by and defined following the laws of the State of New York, United States. Digital Ox Solution LLC and yourself irrevocably consent that the courts of New York shall have exclusive jurisdiction to resolve any dispute which may arise in connection with these terms.</p>
            </div>

            <div class="dos-card p-4 mt-5 border-0" style="background: var(--dos-bg-alt);">
              <h3 class="h5 mb-2">Contact Information</h3>
              <p class="mb-0">If you have any questions regarding these Terms and Conditions, please contact us at:</p>
              <p class="mb-0 mt-2">
                <strong>Email:</strong> <a href="mailto:contact@digitaloxsolution.com">contact@digitaloxsolution.com</a><br>
                <strong>Phone:</strong> +1 (800) 555-0199
              </p>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php
// 3. Include Footer
require_once __DIR__ . '/../assets/inc/footer.php';
?>