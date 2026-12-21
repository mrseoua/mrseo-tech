<?php
/** Shared Signature renderer for isolated previews and approved CMS service routes. */
if (!defined('ABSPATH')) exit;

$variant = mrseo_signature_cms_variant() ?? mrseo_signature_preview_variant() ?? 'seo';
$locale = mrseo_locale();
$content = mrseo_signature_content($locale);
$page = $content['pages'][$variant] ?? null;
if ($page === null) {
    status_header(404);
    require get_404_template();
    return;
}

$interface = $content['interface'];
$quality = $page['quality']['items'] ?? $content['quality'];
$quality_intro = $page['quality']['intro'] ?? $interface['quality'][3];
$quality_art = $page['quality']['art'] ?? $interface['quality_art'];
$contact = mrseo_signature_service_link('contact', $locale);
if ($variant === 'seo' && $locale === 'uk' && mrseo_signature_preview_variant() === 'seo') {
    require __DIR__ . '/signature/seo-reference.php';
    return;
}
// The approved redesign may only render on the isolated noindex OpenCart pair.
if (in_array(mrseo_signature_preview_variant(), ['opencart', 'opencart-ru'], true)
    && !mrseo_signature_cms_variant() && in_array($locale, ['uk', 'ru'], true)) {
    $compact_service = 'opencart';
    $compact = (require __DIR__ . '/signature/content/compact-opencart.php')[$locale];
    $compact_art = __DIR__ . '/signature/compact-opencart-art.php';
    require __DIR__ . '/signature/compact-service.php';
    return;
}
$original_seo_art = $variant === 'seo' && $locale === 'uk';
$diagram = static function (array $scene, bool $is_hero = false) use ($interface): void {
    [$diagram_title, $layout, $nodes] = $scene;
    require __DIR__ . '/signature/diagram.php';
};

add_action('wp_enqueue_scripts', static function () {
    wp_enqueue_style('mrseo-signature-pilot', get_template_directory_uri() . '/assets/signature-pilot.css', ['mrseo-style'], '1.0.1');
    wp_enqueue_style('mrseo-signature-diagrams', get_template_directory_uri() . '/assets/signature-diagrams.css', ['mrseo-signature-pilot'], '1.0.1');
    wp_enqueue_script('mrseo-signature-motion', get_template_directory_uri() . '/assets/signature-motion.js', [], '1.0.0', true);
}, 1300);

get_header();
?>
<main class="msp msp--<?php echo esc_attr($variant); ?>" id="main-content" data-signature-preview="<?php echo esc_attr($variant); ?>">
    <section class="msp-hero">
        <div class="msp-copy">
            <span class="msp-kicker"><?php echo esc_html($page['kicker']); ?></span>
            <h1><?php echo esc_html($page['heading'][0]); ?><br><em><?php echo esc_html($page['heading'][1]); ?></em></h1>
            <p><?php echo esc_html($page['lead']); ?></p>
            <?php if ($contact): ?>
                <a class="msp-cta" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($page['primary']); ?> <span aria-hidden="true">↗</span></a>
            <?php endif; ?>
        </div>
        <?php if ($original_seo_art): ?>
            <?php require __DIR__ . '/signature/seo-hero.php'; ?>
        <?php else: ?>
            <?php $diagram($page['hero'], true); ?>
        <?php endif; ?>
    </section>

    <?php [$intro_label, $intro_title, $intro_accent, $intro_copy] = $page['intro']; ?>
    <section class="msp-intro">
        <span class="msp-kicker"><?php echo esc_html($intro_label); ?></span>
        <h2><?php echo esc_html($intro_title); ?><br><?php echo esc_html($page['intro'][4] ?? ''); ?><em><?php echo esc_html($intro_accent); ?></em></h2>
        <p><?php echo esc_html($intro_copy); ?></p>
    </section>

    <?php foreach ($page['sections'] as $index => $section): ?>
        <?php [$label, $title, $copy, $uk_slug, $link_label, $scene] = $section; ?>
        <section class="msp-service<?php echo $index % 2 ? ' msp-reverse' : ''; ?>">
            <div class="msp-copy">
                <span class="msp-kicker"><?php echo esc_html($label); ?></span>
                <h3><?php echo esc_html($title); ?></h3>
                <p><?php echo esc_html($copy); ?></p>
                <?php if ($url = mrseo_signature_service_link($uk_slug, $locale)): ?>
                    <a class="msp-textlink" href="<?php echo esc_url($url); ?>"><?php echo esc_html($link_label); ?> <span aria-hidden="true">↗</span></a>
                <?php endif; ?>
                <?php foreach ($page['secondary_links'][$scene] ?? [] as [$extra_path, $extra_label]): ?>
                    <?php if ($url = mrseo_signature_service_link($extra_path, $locale)): ?>
                        <a class="msp-textlink" href="<?php echo esc_url($url); ?>"><?php echo esc_html($extra_label); ?> <span aria-hidden="true">↗</span></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php if ($original_seo_art): ?>
                <div class="msp-art" aria-hidden="true">
                    <span class="msp-art-label"><?php echo esc_html(strtoupper($scene)); ?> / DEMO</span>
                    <?php require __DIR__ . '/signature/seo-art.php'; ?>
                </div>
            <?php else: ?>
                <?php $diagram(array_slice($section, 5)); ?>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>

    <section class="msp-quality">
        <span class="msp-kicker"><?php echo esc_html($interface['quality'][0]); ?></span>
        <h2><?php echo esc_html($interface['quality'][1]); ?><br><em><?php echo esc_html($interface['quality'][2]); ?></em></h2>
        <p><?php echo esc_html($quality_intro); ?></p>
        <div class="msp-quality-grid">
            <?php require __DIR__ . '/signature/quality-art.php'; ?>
            <div class="msp-quality-list">
                <?php foreach ($quality as $index => [$title, $copy]): ?>
                    <article>
                        <span><?php echo esc_html(sprintf('%02d.', $index + 1)); ?></span>
                        <div><h3><?php echo esc_html($title); ?></h3><p><?php echo esc_html($copy); ?></p></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="msp-faq">
        <span class="msp-kicker"><?php echo esc_html($interface['faq'][0]); ?></span>
        <h2><?php echo esc_html($interface['faq'][1]); ?> <em><?php echo esc_html($interface['faq'][2]); ?></em></h2>
        <?php foreach ($page['faq'] as [$question, $answer]): ?>
            <details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
        <?php endforeach; ?>
    </section>

    <section class="msp-final">
        <div>
            <span class="msp-kicker"><?php echo esc_html($interface['closing']); ?></span>
            <h2><?php echo esc_html($page['final'][0]); ?><br><em><?php echo esc_html($page['final'][1]); ?></em></h2>
            <p><?php echo esc_html($page['final'][2]); ?></p>
        </div>
        <?php if ($contact): ?>
            <a class="msp-cta" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($interface['contact']); ?> <span aria-hidden="true">↗</span></a>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
