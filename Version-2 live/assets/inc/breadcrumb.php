<?php
/**
 * Reusable Breadcrumb & Back Button Component
 * Expects $breadcrumb_title to be set before inclusion.
 */
$breadcrumb_title = $breadcrumb_title ?? 'Page';

// Output SEO Schema for Breadcrumbs
echo schema_json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Home',
            'item' => SITE_URL . '/index.php'
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => $breadcrumb_title,
            'item' => SITE_URL . ($_SERVER['REQUEST_URI'] ?? '/')
        ]
    ]
]);
?>

<div class="container mt-4 mb-2 position-relative z-1">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        
        <!-- Left Side: Breadcrumb (ADA Compliant) -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 dos-breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?= SITE_URL ?>/index.php">Home</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= e($breadcrumb_title) ?>
                </li>
            </ol>
        </nav>

        <!-- Right Side: Back Button -->
        <button onclick="history.back()" class="btn dos-btn-outline btn-sm d-inline-flex align-items-center gap-2" aria-label="Go back to previous page">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Back</span>
        </button>
        
    </div>
</div>