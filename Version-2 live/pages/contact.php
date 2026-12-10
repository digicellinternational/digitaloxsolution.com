<?php
// 1. SEO & Page Variables
$page_title = 'Contact Us — Digital Ox Solution LLC';
$page_desc  = 'Get in touch with Digital Ox Solution LLC. Request a free consultation for medical billing, credentialing, virtual assistance, or digital marketing.';
$active_page = 'contact';
$breadcrumb_title = 'Contact Us';

// 2. Include Config & Functions for Form Processing
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// 3. Form Processing Logic & URL Parameter Handling
$form_status = '';
$form_message = '';

// Auto-fill the service from the URL parameter (e.g., ?service=Medical%20Billing)
$default_service = isset($_GET['service']) ? sanitize_text($_GET['service']) : '';

$form_data = [
    'first_name' => '', 'last_name' => '', 'email' => '', 
    'phone' => '', 'practice' => '', 
    'service' => $default_service, 
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    
    // Verify CSRF token
    if (!csrf_verify($_POST['csrf_token'] ?? '')) {
        $form_status = 'danger';
        $form_message = 'Security validation failed. Please try again.';
    } 
    // Check Honeypot (Anti-spam)
    elseif (!empty($_POST['website_url'])) {
        $form_status = 'danger';
        $form_message = 'Spam detected. Submission rejected.';
    } 
    else {
        // Sanitize Inputs
        $form_data['first_name'] = sanitize_text($_POST['first_name'] ?? '');
        $form_data['last_name']  = sanitize_text($_POST['last_name'] ?? '');
        $form_data['email']      = sanitize_text($_POST['email'] ?? '');
        $form_data['phone']      = sanitize_text($_POST['phone'] ?? '');
        $form_data['practice']   = sanitize_text($_POST['practice'] ?? '');
        $form_data['service']    = sanitize_text($_POST['service'] ?? '');
        $form_data['message']    = sanitize_text($_POST['message'] ?? '');

        // Basic Validation
        if (empty($form_data['first_name']) || empty($form_data['email']) || empty($form_data['message'])) {
            $form_status = 'danger';
            $form_message = 'Please fill in all required fields.';
        } elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) {
            $form_status = 'danger';
            $form_message = 'Please provide a valid email address.';
        } else {
            
            // --- EMAIL SENDING LOGIC (PHP Native Mail) ---
            $to = 'contact@digitaloxsolution.com';
            $subject = 'New Inquiry from ' . $form_data['first_name'] . ' ' . $form_data['last_name'];
            
            // Prevent email header injection
            $safe_email = str_replace(["\\r", "\\n", "%0a", "%0d"], '', $form_data['email']);
            
            // Build the email body
            $body = "<html><body>";
            $body .= "<h2>New Contact Form Submission</h2>";
            $body .= "<p><strong>Name:</strong> " . e($form_data['first_name'] . ' ' . $form_data['last_name']) . "</p>";
            $body .= "<p><strong>Email:</strong> " . e($safe_email) . "</p>";
            $body .= "<p><strong>Phone:</strong> " . e($form_data['phone']) . "</p>";
            $body .= "<p><strong>Practice:</strong> " . e($form_data['practice']) . "</p>";
            $body .= "<p><strong>Service:</strong> " . e($form_data['service']) . "</p>";
            $body .= "<hr>";
            $body .= "<p><strong>Message:</strong><br>" . nl2br(e($form_data['message'])) . "</p>";
            $body .= "</body></html>";

            // Headers
            $headers  = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: Digital Ox Solution <no-reply@digitaloxsolution.com>" . "\r\n";
            $headers .= "Reply-To: " . $safe_email . "\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();

            // Send Email
            $mail_sent = @mail($to, $subject, $body, $headers);

            if ($mail_sent) {
                // SUCCESS: Show ONLY the JavaScript popup
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(function() {
                            alert('Thank you! We have received your request. We will reply to your email within 24 hours.');
                        }, 300); 
                    });
                </script>";

                // Clear form on success
                $form_data = array_map(fn() => '', $form_data);
            } else {
                // ERROR: Set message for inline display
                $form_status = 'danger';
                $form_message = 'There was an error sending your message. Please try again later or email us directly at contact@digitaloxsolution.com.';
            }
        }
    }
}

// 4. Include Header & Navbar
require_once __DIR__ . '/../assets/inc/header.php';
require_once __DIR__ . '/../assets/inc/navbar.php';

// 5. AEO/GEO Structured Data (Updated Phone Number)
echo schema_json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'ContactPage',
    'mainEntity' => [
        '@type' => 'Organization',
        'name' => 'Digital Ox Solution LLC',
        'url' => SITE_URL,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '17027 Enchanted Cir E',
            'addressLocality' => 'Sugar Land',
            'addressRegion' => 'TX',
            'postalCode' => '77498-4833',
            'addressCountry' => 'US'
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => 'contact@digitaloxsolution.com',
            'telephone' => '+18322782592', // Updated Number
            'areaServed' => 'US',
            'availableLanguage' => 'English'
        ]
    ]
]);
?>

<!-- Include the Breadcrumb Component -->
<?php require_once __DIR__ . '/../assets/inc/breadcrumb.php'; ?>

<main id="main-content" role="main" class="position-relative z-1">
  
  <!-- Hero Section -->
  <section class="dos-section dos-section-secondary text-center" aria-labelledby="contact-hero-heading">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h1 id="contact-hero-heading" class="display-5 fw-bold mb-4">
            Let's Optimize Your Practice
          </h1>
          <p class="lead dos-text-secondary mb-0">
            Ready to streamline your operations and grow your revenue? Contact our team of experts today for a free practice assessment.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Form & Info Section -->
  <section class="dos-section" aria-labelledby="contact-form-heading">
    <div class="container">
      <div class="row g-5">
        
        <!-- Left Column: Contact Information -->
        <div class="col-lg-5">
          <h2 class="h4 mb-4">Get in Touch</h2>
          <p class="dos-text-secondary mb-4">
            Whether you are looking to outsource your entire billing department, need credentialing help, or want to grow your online presence, we have a solution for your practice.
          </p>

          <div class="d-flex align-items-start mb-4">
            <div class="me-3 mt-1 text-success">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </div>
            <div>
              <h3 class="h6 mb-1">Phone</h3>
              <!-- Updated Number & Link -->
              <p class="dos-text-secondary mb-0"><a href="tel:+18322782592" class="text-decoration-none text-reset">+1 (832) 278-2592</a></p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <div class="me-3 mt-1 text-success">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
            </div>
            <div>
              <h3 class="h6 mb-1">Email</h3>
              <p class="dos-text-secondary mb-0"><a href="mailto:contact@digitaloxsolution.com" class="text-decoration-none text-reset">contact@digitaloxsolution.com</a></p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-4">
            <div class="me-3 mt-1 text-success">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </div>
            <div>
              <h3 class="h6 mb-1">Headquarters</h3>
              <!-- Updated Address -->
              <p class="dos-text-secondary mb-0">17027 Enchanted Cir E<br>Sugar Land, TX 77498-4833<br>United States</p>
            </div>
          </div>

          <!-- HIPAA Compliance Notice -->
          <div class="dos-card p-4 mt-5 border-0" style="background: rgba(220, 53, 69, 0.05); border-left: 4px solid #dc3545 !important;">
            <h3 class="h6 mb-2 text-danger d-flex align-items-center gap-2">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
              HIPAA Notice
            </h3>
            <p class="small dos-text-secondary mb-0">
              <strong>Please do not include any Protected Health Information (PHI)</strong> (such as patient names, dates of birth, or medical records) in this form. This form is for general business inquiries only. For secure PHI transfer, we use a BAA-covered, encrypted portal.
            </p>
          </div>
        </div>

        <!-- Right Column: The Form -->
        <div class="col-lg-7">
          <div class="dos-card p-4 p-md-5 h-100">
            <h2 id="contact-form-heading" class="h4 mb-4">Request a Free Consultation</h2>
            
            <!-- Alert Messages (ONLY SHOWS FOR ERRORS NOW) -->
            <?php if ($form_status === 'danger' && $form_message): ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= e($form_message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php endif; ?>

            <form id="dos-contact-form" method="POST" action="<?= e($_SERVER['REQUEST_URI']) ?>" class="needs-validation" novalidate>
              <!-- CSRF Token -->
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              
              <!-- Honeypot (Hidden from humans) -->
              <div class="d-none" aria-hidden="true">
                <label for="website_url">Website</label>
                <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
              </div>

              <div class="row g-3">
                <div class="col-md-6">
                  <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="first_name" name="first_name" value="<?= e($form_data['first_name']) ?>" required>
                  <div class="invalid-feedback">Please enter your first name.</div>
                </div>
                
                <div class="col-md-6">
                  <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="last_name" name="last_name" value="<?= e($form_data['last_name']) ?>" required>
                  <div class="invalid-feedback">Please enter your last name.</div>
                </div>

                <div class="col-md-6">
                  <label for="email" class="form-label">Work Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="email" name="email" value="<?= e($form_data['email']) ?>" required>
                  <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>

                <div class="col-md-6">
                  <label for="phone" class="form-label">Phone Number</label>
                  <input type="tel" class="form-control" id="phone" name="phone" value="<?= e($form_data['phone']) ?>">
                </div>

                <div class="col-md-6">
                  <label for="practice" class="form-label">Practice Name</label>
                  <input type="text" class="form-control" id="practice" name="practice" value="<?= e($form_data['practice']) ?>">
                </div>

                <div class="col-md-6">
                  <label for="service" class="form-label">Service of Interest</label>
                  <select class="form-select" id="service" name="service">
                    <option value="" selected disabled>Select a service...</option>
                    <option value="Medical Billing" <?= $form_data['service'] === 'Medical Billing' ? 'selected' : '' ?>>Medical Billing Services</option>
                    <option value="Credentialing" <?= $form_data['service'] === 'Credentialing' ? 'selected' : '' ?>>Credentialing & Licensing</option>
                    <option value="Virtual Assistance" <?= $form_data['service'] === 'Virtual Assistance' ? 'selected' : '' ?>>Virtual Assistance Services</option>
                    <option value="Digital Marketing" <?= $form_data['service'] === 'Digital Marketing' ? 'selected' : '' ?>>Digital Marketing Services</option>
                    <option value="Other" <?= $form_data['service'] === 'Other' ? 'selected' : '' ?>>Other / General Inquiry</option>
                  </select>
                </div>

                <div class="col-12">
                  <label for="message" class="form-label">How can we help? <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="message" name="message" rows="5" required placeholder="Please provide general business details. Do not include patient information."><?= e($form_data['message']) ?></textarea>
                  <div class="invalid-feedback">Please enter a message.</div>
                </div>

                <div class="col-12 mt-4">
                  <button type="submit" name="contact_submit" class="btn dos-btn-primary btn-lg w-100">
                    Send Inquiry
                  </button>
                  <p class="text-center dos-text-muted small mt-3 mb-0">
                    By submitting this form, you agree to our <a href="<?= SITE_URL ?>/pages/privacy-policy" class="text-decoration-none">Privacy Policy</a>.
                  </p>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<?php
// 6. Include Footer
require_once __DIR__ . '/../assets/inc/footer.php';
?>