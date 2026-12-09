<?php
// 1. SEO & Page Variables
$page_title = 'Our Services — Digital Ox Solution LLC';
$page_desc  = 'Explore our premium healthcare solutions: Medical Billing, Credentialing & Licensing, Virtual Assistance, and Digital Marketing. HIPAA-compliant and US-based experts.';
$active_page = 'services';
$breadcrumb_title = 'Our Services';

// 2. Include Header & Navbar
require_once __DIR__ . '/../assets/inc/header.php';
require_once __DIR__ . '/../assets/inc/navbar.php';

// 3. AEO/GEO Structured Data (Schema.org for Services)
echo schema_json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Digital Ox Solution LLC Services',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'item' => ['@type' => 'Service', 'name' => 'Medical Billing Services', 'provider' => ['@type' => 'Organization', 'name' => 'Digital Ox Solution LLC']]],
        ['@type' => 'ListItem', 'position' => 2, 'item' => ['@type' => 'Service', 'name' => 'Credentialing & Licensing Services', 'provider' => ['@type' => 'Organization', 'name' => 'Digital Ox Solution LLC']]],
        ['@type' => 'ListItem', 'position' => 3, 'item' => ['@type' => 'Service', 'name' => 'Virtual Assistance Services', 'provider' => ['@type' => 'Organization', 'name' => 'Digital Ox Solution LLC']]],
        ['@type' => 'ListItem', 'position' => 4, 'item' => ['@type' => 'Service', 'name' => 'Digital Marketing Services', 'provider' => ['@type' => 'Organization', 'name' => 'Digital Ox Solution LLC']]]
    ]
]);
?>

<!-- Include the Breadcrumb Component -->
<?php require_once __DIR__ . '/../assets/inc/breadcrumb.php'; ?>

<main id="main-content" role="main" class="position-relative z-1">
  
  <!-- Hero Section -->
  <section class="dos-section dos-section-secondary text-center" aria-labelledby="services-hero-heading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <span class="badge dos-trust-badge mb-3">Our Expertise</span>
          <h1 id="services-hero-heading" class="display-5 fw-bold mb-4">
            Comprehensive Practice Solutions
          </h1>
          <p class="lead dos-text-secondary mb-0">
            We provide a full suite of HIPAA-compliant administrative and growth services designed to streamline your operations and maximize your revenue.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Detailed Services Section -->
  <section class="dos-section" aria-label="Detailed service offerings">
    <div class="container">
      
      <!-- 1. Medical Billing Services -->
      <div class="row align-items-center g-5 mb-5 pb-5 border-bottom" style="border-color: var(--dos-border) !important;">
        <div class="col-lg-6">
          <span class="badge dos-trust-badge mb-3">Revenue Cycle Management</span>
          <h2 class="display-6 fw-bold mb-4">Medical Billing Services</h2>
          <p class="dos-text-secondary mb-4">
            Stop leaving money on the table. Our end-to-end medical billing solutions ensure that every claim is accurately coded, scrubbed for errors, and submitted promptly. We aggressively follow up on denials and aging accounts receivable so you get paid faster.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">99.5% First-Pass Acceptance</strong>
                <span class="dos-text-secondary small">Pre-submission scrubbing eliminates costly payer rejections.</span>
              </div>
            </li>
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Denial & AR Management</strong>
                <span class="dos-text-secondary small">Root-cause analysis and aggressive appeals for unpaid claims.</span>
              </div>
            </li>
            <li class="d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Patient Billing Support</strong>
                <span class="dos-text-secondary small">Professional handling of patient statements and payment plans.</span>
              </div>
            </li>
          </ul>
          <!-- Book Button -->
          <a href="<?= SITE_URL ?>/pages/contact.php?service=Medical%20Billing" class="btn dos-btn-primary mt-3">
            Book This Service
          </a>
        </div>
        <div class="col-lg-6">
          <div class="dos-card p-4 p-md-5" style="background: var(--dos-bg-alt);">
             <h3 class="h5 mb-3">What's Included:</h3>
             <ul class="list-unstyled dos-text-secondary mb-0">
               <li class="mb-2">• Charge Entry & Claim Generation</li>
               <li class="mb-2">• Electronic & Paper Claim Submission</li>
               <li class="mb-2">• Payment Posting & Reconciliation</li>
               <li class="mb-2">• Eligibility & Benefits Verification</li>
               <li>• Reporting & Analytics Dashboard</li>
             </ul>
          </div>
        </div>
      </div>

      <!-- 2. Credentialing & Licensing Services -->
      <div class="row align-items-center g-5 mb-5 pb-5 border-bottom flex-lg-row-reverse" style="border-color: var(--dos-border) !important;">
        <div class="col-lg-6">
          <span class="badge dos-trust-badge mb-3">Provider Enrollment</span>
          <h2 class="display-6 fw-bold mb-4">Credentialing & Licensing</h2>
          <p class="dos-text-secondary mb-4">
            Navigating the complex web of payer enrollment and state licensing is tedious and time-consuming. We handle the entire credentialing lifecycle, ensuring your providers are fully enrolled, in-network, and billable without administrative delays.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Payer Contracting</strong>
                <span class="dos-text-secondary small">Negotiating and securing favorable contracts with commercial and government payers.</span>
              </div>
            </li>
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">State Licensing</strong>
                <span class="dos-text-secondary small">Managing initial license applications and renewals across multiple states.</span>
              </div>
            </li>
            <li class="d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">CAQH ProView Management</strong>
                <span class="dos-text-secondary small">Keeping your provider profiles up-to-date and attested.</span>
              </div>
            </li>
          </ul>
          <!-- Book Button -->
          <a href="<?= SITE_URL ?>/pages/contact.php?service=Credentialing" class="btn dos-btn-primary mt-3">
            Book This Service
          </a>
        </div>
        <div class="col-lg-6">
          <div class="dos-card p-4 p-md-5" style="background: var(--dos-bg-alt);">
             <h3 class="h5 mb-3">What's Included:</h3>
             <ul class="list-unstyled dos-text-secondary mb-0">
               <li class="mb-2">• Initial Payer Applications</li>
               <li class="mb-2">• Re-credentialing & Updates</li>
               <li class="mb-2">• Hospital Privileges</li>
               <li class="mb-2">• NPI & Taxonomy Updates</li>
               <li>• Expirables Tracking (Malpractice, Licenses)</li>
             </ul>
          </div>
        </div>
      </div>

      <!-- 3. Virtual Assistance Services -->
      <div class="row align-items-center g-5 mb-5 pb-5 border-bottom" style="border-color: var(--dos-border) !important;">
        <div class="col-lg-6">
          <span class="badge dos-trust-badge mb-3">Administrative Support</span>
          <h2 class="display-6 fw-bold mb-4">Virtual Assistance Services</h2>
          <p class="dos-text-secondary mb-4">
            Give your clinical staff their time back. Our dedicated virtual assistants act as an extension of your front desk, handling administrative and clerical tasks with the utmost professionalism and strict adherence to HIPAA guidelines.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Patient Scheduling</strong>
                <span class="dos-text-secondary small">Managing appointments, cancellations, and reminders to reduce no-shows.</span>
              </div>
            </li>
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Insurance Verification</strong>
                <span class="dos-text-secondary small">Checking eligibility and benefits prior to patient visits to prevent billing surprises.</span>
              </div>
            </li>
            <li class="d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Data Entry & Intake</strong>
                <span class="dos-text-secondary small">Accurate entry of patient demographics and clinical data into your EHR.</span>
              </div>
            </li>
          </ul>
          <!-- Book Button -->
          <a href="<?= SITE_URL ?>/pages/contact.php?service=Virtual%20Assistance" class="btn dos-btn-primary mt-3">
            Book This Service
          </a>
        </div>
        <div class="col-lg-6">
          <div class="dos-card p-4 p-md-5" style="background: var(--dos-bg-alt);">
             <h3 class="h5 mb-3">What's Included:</h3>
             <ul class="list-unstyled dos-text-secondary mb-0">
               <li class="mb-2">• Inbound/Outbound Calling</li>
               <li class="mb-2">• Patient Intake & Registration</li>
               <li class="mb-2">• Medical Records Management</li>
               <li class="mb-2">• Prior Authorizations</li>
               <li>• Inbox & Fax Management</li>
             </ul>
          </div>
        </div>
      </div>

      <!-- 4. Digital Marketing Services -->
      <div class="row align-items-center g-5 flex-lg-row-reverse">
        <div class="col-lg-6">
          <span class="badge dos-trust-badge mb-3">Practice Growth</span>
          <h2 class="display-6 fw-bold mb-4">Digital Marketing Services</h2>
          <p class="dos-text-secondary mb-4">
            In today's digital age, your online presence is your first impression. We provide healthcare-specific marketing solutions designed to attract new patients, build trust, and establish your practice as a leader in your community.
          </p>
          <ul class="list-unstyled mb-4">
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Healthcare SEO</strong>
                <span class="dos-text-secondary small">Optimizing your website to rank higher in local search results when patients need you.</span>
              </div>
            </li>
            <li class="mb-3 d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Reputation Management</strong>
                <span class="dos-text-secondary small">Monitoring and responding to patient reviews to maintain a 5-star online reputation.</span>
              </div>
            </li>
            <li class="d-flex align-items-start gap-3">
              <span class="text-success fs-5 mt-1">✓</span>
              <div>
                <strong class="d-block">Social Media Management</strong>
                <span class="dos-text-secondary small">Engaging content creation to keep your patients informed and connected.</span>
              </div>
            </li>
          </ul>
          <!-- Book Button -->
          <a href="<?= SITE_URL ?>/pages/contact.php?service=Digital%20Marketing" class="btn dos-btn-primary mt-3">
            Book This Service
          </a>
        </div>
        <div class="col-lg-6">
          <div class="dos-card p-4 p-md-5" style="background: var(--dos-bg-alt);">
             <h3 class="h5 mb-3">What's Included:</h3>
             <ul class="list-unstyled dos-text-secondary mb-0">
               <li class="mb-2">• Local SEO & Google Business Profile</li>
               <li class="mb-2">• Website Design & Optimization</li>
               <li class="mb-2">• PPC Advertising (Google Ads)</li>
               <li class="mb-2">• Content Marketing & Blogging</li>
               <li>• Monthly Performance Reporting</li>
             </ul>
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