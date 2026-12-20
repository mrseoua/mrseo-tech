<?php
/** Canonical UA/RU CMS SEO landings. The private preview routes remain independent. */
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/system.php';

function mrseo_signature_cms_routes(): array {
    return [
        'opencart-seo' => 'opencart',
        'wordpress-seo' => 'wordpress',
        'ru/opencart-seo' => 'opencart-ru',
        'ru/wordpress-seo' => 'wordpress-ru',
    ];
}
function mrseo_signature_cms_variant(): ?string {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    return mrseo_signature_cms_routes()[$path] ?? null;
}
function mrseo_signature_cms_page(): ?array {
    $variant = mrseo_signature_cms_variant();
    return $variant === null ? null : (mrseo_signature_content(mrseo_locale())['pages'][$variant] ?? null);
}
add_action('init', static function () {
    foreach (array_keys(mrseo_signature_cms_routes()) as $path) {
        add_rewrite_rule('^' . preg_quote($path, '#') . '/?$', 'index.php?mrseo_service=' . basename($path), 'top');
    }
}, 13);
add_action('init', static function () {
    if (get_option('mrseo_cms_signature_rules_v1') !== 'ready') {
        flush_rewrite_rules(false);
        update_option('mrseo_cms_signature_rules_v1', 'ready', false);
    }
}, 99);
add_filter('pre_handle_404', static function ($pre) {
    if (!mrseo_signature_cms_variant()) return $pre;
    global $wp_query;
    if ($wp_query) $wp_query->is_404 = false;
    status_header(200);
    return true;
}, PHP_INT_MAX);
add_filter('redirect_canonical', static fn($url) => mrseo_signature_cms_variant() ? false : $url, PHP_INT_MAX);
add_filter('template_include', static function ($template) {
    return mrseo_signature_cms_variant() ? get_template_directory() . '/inc/signature-seo-preview.php' : $template;
}, PHP_INT_MAX);
add_filter('pre_get_document_title', static function ($title) {
    $page = mrseo_signature_cms_page();
    return $page ? $page['title'] . ' | MrSeo.tech' : $title;
}, PHP_INT_MAX);
add_action('wp_head', static function () {
    $page = mrseo_signature_cms_page();
    if (!$page) return;
    echo '<meta name="description" content="' . esc_attr($page['description']) . '">' . "\n";
    $entry = mrseo_i18n_current_entry();
    if (!$entry) return;
    echo '<script type="application/ld+json">' . wp_json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => implode(' ', $page['heading']),
        'description' => $page['description'],
        'url' => $entry['canonical'],
        'provider' => ['@type' => 'Organization', 'name' => 'MrSeo.tech', 'url' => home_url('/')],
    ], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}, 6);
