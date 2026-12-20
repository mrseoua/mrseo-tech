<?php
/** Registries for unlisted previews and locale-specific Signature content. */
if (!defined('ABSPATH')) exit;

function mrseo_signature_preview_routes(): array {
    return [
        'seo-signature-preview' => 'seo',
        'google-ads-signature-preview' => 'ads',
        'online-store-signature-preview' => 'shop',
        'website-design-signature-preview' => 'sites',
        'web-development-signature-preview' => 'development',
        'opencart-seo-signature-preview' => 'opencart',
        'wordpress-seo-signature-preview' => 'wordpress',
        'ru/opencart-seo-signature-preview' => 'opencart-ru',
        'ru/wordpress-seo-signature-preview' => 'wordpress-ru',
    ];
}

function mrseo_signature_preview_variant(): ?string {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    return mrseo_signature_preview_routes()[$path] ?? null;
}

function mrseo_signature_content(string $locale): ?array {
    static $content = [];
    if (!isset(mrseo_i18n_locale_codes()[$locale])) return null;
    if (!array_key_exists($locale, $content)) {
        $file = __DIR__ . '/content/' . $locale . '.php';
        $content[$locale] = is_file($file) ? require $file : null;
        if (in_array($locale, ['uk', 'ru'], true)) {
            $cms = require __DIR__ . '/content/cms-services.php';
            if ($content[$locale] === null) {
                $content[$locale] = $cms[$locale];
            } else {
                $content[$locale]['pages'] += $cms[$locale]['pages'];
            }
        }
    }
    return $content[$locale];
}

function mrseo_signature_service_link(string $uk_slug, string $locale): ?string {
    $slug = mrseo_i18n_matching_slug('uk', $uk_slug, $locale);
    if ($slug === null) return null;
    foreach (mrseo_i18n_inventory() as $entry) {
        if ($entry['language'] === $locale && $entry['slug'] === $slug) return $entry['canonical'];
    }
    return null;
}
