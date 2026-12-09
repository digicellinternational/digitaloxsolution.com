<?php
$page_title = 'Digital Ox Solution LLC — Medical Billing & Revenue Cycle Management';
$page_desc  = 'HIPAA-compliant medical billing, credentialing, coding, and full RCM for U.S. practices. 99.5% first-pass acceptance, certified coders, transparent reporting.';
$active_page = 'home';
require_once __DIR__ . '/assets/inc/header.php';
require_once __DIR__ . '/assets/inc/navbar.php';
?>

<main id="main-content" role="main">
  <?php require_once __DIR__ . '/sections/hero.php'; ?>
  <?php require_once __DIR__ . '/sections/services.php'; ?>
  <?php require_once __DIR__ . '/sections/process.php'; ?>
  <?php require_once __DIR__ . '/sections/why-us.php'; ?>
  <?php require_once __DIR__ . '/sections/testimonials.php'; ?>
  <?php require_once __DIR__ . '/sections/faq.php'; ?>
  <?php require_once __DIR__ . '/sections/cta.php'; ?>
</main>

<?php require_once __DIR__ . '/assets/inc/footer.php'; ?>