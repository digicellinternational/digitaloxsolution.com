<?php
declare(strict_types=1);

/**
 * Escape output for HTML context (XSS prevention).
 */
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate a CSRF token for forms.
 */
function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token.
 */
function csrf_verify(?string $token): bool {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    // Ensure the token exists in both POST and SESSION
    if (isset($_SESSION['csrf_token']) && !empty($token) && hash_equals($_SESSION['csrf_token'], $token)) {
        return true;
    }
    return false;
}

/**
 * Sanitize a plain-text input.
 */
function sanitize_text(?string $input): string {
    return trim(strip_tags($input ?? ''));
}

/**
 * Output JSON-LD schema (SEO/AEO/GEO).
 */
function schema_json_ld(array $data): string {
    return '<script type="application/ld+json">' .
        json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
        '</script>';
}

/**
 * Load an asset with a cache-busting version query.
 */
function asset(string $path): string {
    $full = __DIR__ . '/../' . ltrim($path, '/');
    $ver = file_exists($full) ? filemtime($full) : '1.0';
    return SITE_URL . '/' . ltrim($path, '/') . '?v=' . $ver;
}