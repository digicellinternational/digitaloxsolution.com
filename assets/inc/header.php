<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$page_title = $page_title ?? SITE_NAME . ' — Medical Billing & RCM';
$page_desc  = $page_desc  ?? 'Digital Ox Solution LLC delivers HIPAA-compliant medical billing, credentialing, coding, and full revenue cycle management for U.S. healthcare practices.';
$canonical  = $canonical  ?? SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!doctype html>
<html lang="en" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <meta name="description" content="<?= e($page_desc) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">

  <!-- Open Graph / Social -->
  <meta property="og:title" content="<?= e($page_title) ?>">
  <meta property="og:description" content="<?= e($page_desc) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:type" content="website">

  <!-- Preconnect + Fonts: Roboto Slab (headings) & Poppins (body/UI) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Roboto+Slab:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- Project CSS (order matters) -->
  <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/theme.css') ?>">
  <link rel="stylesheet" href="<?= asset('assets/css/responsive.css') ?>">

  <!-- Theme restoration before paint (avoids flash) -->
  <script>
    (function () {
      const stored = localStorage.getItem('dos-theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      const theme = stored || (prefersDark ? 'dark' : 'light');
      document.documentElement.setAttribute('data-theme', theme);
    })();
  </script>

  <!-- Organization + MedicalBusiness schema (AEO/GEO) -->
  <?= schema_json_ld([
      '@context' => 'https://schema.org',
      '@type'    => ['Organization', 'MedicalBusiness'],
      'name'     => SITE_NAME,
      'url'      => SITE_URL,
      'description' => 'HIPAA-compliant medical billing and revenue cycle management for U.S. healthcare practices.',
      'areaServed' => 'United States',
      'knowsAbout' => ['Medical Billing', 'Revenue Cycle Management', 'Medical Credentialing', 'Medical Coding', 'Denial Management'],
  ]) ?>
</head>
<body>
<a class="visually-hidden-focusable skip-link" href="#main-content">Skip to main content</a>