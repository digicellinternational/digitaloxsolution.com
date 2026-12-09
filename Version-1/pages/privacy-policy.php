<?php
// 1. SEO & Page Variables
$page_title = 'Privacy Policy — Digital Ox Solution LLC';
$page_desc  = 'Read the Privacy Policy for Digital Ox Solution LLC. Learn how we protect your data, ensure HIPAA compliance, and handle personal information securely.';
$active_page = 'privacy';
$breadcrumb_title = 'Privacy Policy';

// 2. Include Header & Navbar
require_once __DIR__ . '/../assets/inc/header.php';
require_once __DIR__ . '/../assets/inc/navbar.php';
?>

<!-- Include the Breadcrumb Component -->
<?php require_once __DIR__ . '/../assets/inc/breadcrumb.php'; ?>

<main id="main-content" role="main" class="position-relative z-1">
  
  <!-- Hero Section -->
  <section class="dos-section dos-section-secondary text-center" aria-labelledby="privacy-hero-heading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h1 id="privacy-hero-heading" class="display-5 fw-bold mb-4">
            Privacy Policy
          </h1>
          <p class="lead dos-text-secondary mb-0">
            Last Updated: <?= date('F d, Y') ?>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Content Section -->
  <section class="dos-section" aria-label="Privacy policy content">
    <div class="container">
      <div class="row g-5">
        
        <!-- Sidebar Navigation (Sticky on Desktop) -->
        <div class="col-lg-3 d-none d-lg-block">
          <div class="dos-card p-4 position-sticky" style="top: 100px;">
            <h2 class="h6 mb-3 text-uppercase text-muted fw-bold">Table of Contents</h2>
            <nav class="nav flex-column nav-pills dos-legal-nav" aria-label="Privacy navigation">
              <a class="nav-link" href="#introduction">1. Introduction</a>
              <a class="nav-link" href="#collection">2. Information We Collect</a>
              <a class="nav-link" href="#hipaa">3. HIPAA & PHI</a>
              <a class="nav-link" href="#usage">4. How We Use Data</a>
              <a class="nav-link" href="#sharing">5. Data Sharing</a>
              <a class="nav-link" href="#security">6. Data Security</a>
              <a class="nav-link" href="#rights">7. Your Rights</a>
              <a class="nav-link" href="#contact">8. Contact Us</a>
            </nav>
          </div>
        </div>

        <!-- Main Text Content -->
        <div class="col-lg-9">
          <div class="dos-legal-content dos-text-secondary">
            
            <div id="introduction" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">1. Introduction</h2>
              <p>Digital Ox Solution LLC ("we," "us," or "our") respects your privacy and is committed to protecting your personal data. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website <a href="<?= SITE_URL ?>">digitaloxsolution.com</a> or use our services.</p>
              <p>By using our website or services, you agree to the collection and use of information in accordance with this policy.</p>
            </div>

            <div id="collection" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">2. Information We Collect</h2>
              <p>We collect information that you voluntarily provide to us when you express an interest in obtaining information about us or our products and Services, when you participate in activities on the Website, or otherwise when you contact us.</p>
              <ul class="mb-4">
                <li class="mb-2"><strong>Personal Information:</strong> Name, email address, phone number, and practice name provided via our contact forms.</li>
                <li class="mb-2"><strong>Business Information:</strong> Information regarding your practice, billing needs, and service preferences.</li>
                <li><strong>Technical Data:</strong> IP address, browser type, operating system, and usage data collected via cookies and analytics tools to improve site performance.</li>
              </ul>
            </div>

            <div id="hipaa" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">3. HIPAA & Protected Health Information (PHI)</h2>
              <p>Digital Ox Solution LLC operates in strict compliance with the Health Insurance Portability and Accountability Act (HIPAA). We are committed to safeguarding Protected Health Information (PHI).</p>
              <p><strong>Important Notice:</strong> Our public-facing website (including all contact forms) is intended for general business inquiries only. <strong>Do not submit PHI through this website.</strong> Any transmission of PHI between our clients and our company is conducted exclusively through secure, encrypted, and HIPAA-compliant channels governed by a signed Business Associate Agreement (BAA).</p>
            </div>

            <div id="usage" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">4. How We Use Your Information</h2>
              <p>We use the information we collect or receive to:</p>
              <ul class="mb-4">
                <li class="mb-2">Respond to your inquiries and provide requested services.</li>
                <li class="mb-2">Send administrative information, updates, and marketing communications (you may opt out at any time).</li>
                <li class="mb-2">Improve our website functionality, security, and user experience.</li>
                <li>Comply with legal obligations and enforce our Terms of Service.</li>
              </ul>
            </div>

            <div id="sharing" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">5. Data Sharing and Disclosure</h2>
              <p>We do not sell, rent, or trade your personal information. We may share information in the following limited circumstances:</p>
              <ul class="mb-4">
                <li class="mb-2"><strong>Service Providers:</strong> Trusted third-party vendors (such as web hosting and email providers) who assist us in operating our website, subject to strict confidentiality agreements.</li>
                <li class="mb-2"><strong>Legal Compliance:</strong> When required by law, subpoena, or to protect our rights and the safety of others.</li>
                <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets.</li>
              </ul>
            </div>

            <div id="security" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">6. Data Security</h2>
              <p>We have implemented appropriate technical and organizational security measures designed to protect the security of any personal information we process. This includes the use of SSL/TLS encryption for data in transit and strict access controls for our internal databases.</p>
              <p>However, despite our safeguards and efforts to secure your information, no electronic transmission over the Internet or information storage technology can be guaranteed to be 100% secure.</p>
            </div>

            <div id="rights" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">7. Your Privacy Rights</h2>
              <p>Depending on your location (including California residents under the CCPA), you may have the right to:</p>
              <ul class="mb-4">
                <li class="mb-2">Request access to the personal information we collect.</li>
                <li class="mb-2">Request that we correct or delete your personal information.</li>
                <li>Opt-out of marketing communications.</li>
              </ul>
              <p>To exercise these rights, please contact us using the information provided below.</p>
            </div>

            <div id="contact" class="mb-5 scroll-margin-top">
              <h2 class="h3 text-primary mb-3">8. Contact Us</h2>
              <p>If you have questions or comments about this Privacy Policy, please contact our privacy team at:</p>
              <div class="dos-card p-4 border-0" style="background: var(--dos-bg-alt);">
                <p class="mb-1"><strong><?= SITE_NAME ?></strong></p>
                <p class="mb-1">Attn: Privacy Officer</p>
                <p class="mb-1">123 Healthcare Blvd, Suite 400, New York, NY 10001</p>
                <p class="mb-0">
                  <strong>Email:</strong> <a href="mailto:contact@digitaloxsolution.com">contact@digitaloxsolution.com</a><br>
                  <strong>Phone:</strong> +1 (800) 555-0199
                </p>
              </div>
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