<?php
declare(strict_types=1);

/**
 * Digital Ox Solution LLC — Global Configuration
 * Security: credentials never committed; use environment variables in production.
 */

define('SITE_NAME', 'Digital Ox Solution LLC');
define('SITE_TAGLINE', 'Accurate Billing. Better Results.');
define('SITE_URL', 'https://www.digitaloxsolution.com'); // replace with live domain

// Database — only used where persistence is required (contact log, client remarks).
// Use environment variables; never hardcode production credentials.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'digitalox_rcm');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');

// Security headers (send in production via .htaccess or PHP header())
// header('Content-Security-Policy: default-src \'self\'; font-src https://fonts.gstatic.com; style-src \'self\' https://fonts.googleapis.com \'unsafe-inline\';');
// header('X-Content-Type-Options: nosniff');
// header('X-Frame-Options: DENY');
// header('Referrer-Policy: strict-origin-when-cross-origin');

/**
 * HIPAA NOTE:
 * This website does NOT store PHI (Protected Health Information) in public-facing code.
 * The contact form collects only business contact details. Any clinical/billing data
 * exchange must occur over a BAA-covered, encrypted portal — never via email or this site.
 */