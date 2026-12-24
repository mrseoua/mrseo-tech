<?php
/** Compact service renderer. Opt-in through isolated preview route only. */
if (!defined('ABSPATH')) exit;
$e = static function ($value): void { echo esc_html($value); };
$visual = $compact['visual'];
add_action('wp_enqueue_scripts', static function () {
    wp_enqueue_style('mrseo-compact-service', get_template_directory_uri() . '/assets/compact-service.css', ['mrseo-style'], '1.0.0');
}, 1300);
get_header();
?>
<main class="oc-concept" id="main-content" data-signature-preview="<?php $e($variant); ?>" data-compact-service="<?php $e($compact_service); ?>">
    <section class="oc-hero oc-wrap">
        <div class="oc-lead">
            <span class="oc-tag"><?php $e($page['kicker']); ?></span>
            <h1><?php $e($page['heading'][0]); ?> <span><?php $e($page['heading'][1]); ?></span></h1>
            <p><?php $e($page['lead']); ?></p>
            <?php if ($contact): ?><a class="oc-button" href="<?php echo esc_url($contact); ?>"><?php $e($page['primary']); ?> <span aria-hidden="true">↗</span></a><?php endif; ?>
        </div>
        <?php require $compact_art; ?>
    </section>
    <section class="oc-section oc-wrap">
        <div class="oc-section-head"><div><span class="oc-tag"><?php $e($page['intro'][0]); ?></span><h2><?php $e($page['intro'][1]); ?>.<br><span><?php $e($compact['intro_accent']); ?></span></h2></div><p><?php $e($page['intro'][3]); ?></p></div>
        <div class="oc-methods">
        <?php foreach ($page['sections'] as [$label, $title, $copy, $uk_slug, $link_label]): ?>
            <article class="oc-method"><span class="oc-tag"><?php $e($label); ?></span><h3><?php $e($title); ?></h3><p><?php $e($copy); ?></p><?php if ($url = mrseo_signature_service_link($uk_slug, $locale)): ?><a href="<?php echo esc_url($url); ?>"><?php $e($link_label); ?> <span aria-hidden="true">↗</span></a><?php endif; ?></article>
        <?php endforeach; ?>
        </div>
    </section>
    <section class="oc-audit oc-wrap">
        <div class="oc-section-head"><div><span class="oc-tag"><?php $e($compact['audit_label']); ?></span><h2><?php $e($compact['audit_heading'][0]); ?><br><span><?php $e($compact['audit_heading'][1]); ?></span></h2></div><p><?php $e($compact['audit_intro']); ?></p></div>
        <dl class="oc-audit-list">
            <?php foreach ($compact['audit'] as [$title, $copy]): ?><div><dt><?php $e($title); ?></dt><dd><?php $e($copy); ?></dd></div><?php endforeach; ?>
        </dl>
        <div class="oc-delivery"><div><h3><?php $e($compact['delivery'][0]); ?></h3><p><?php $e($compact['delivery'][1]); ?></p></div>
            <ul><?php foreach ($compact['delivery'][2] as $item): ?><li><?php $e($item); ?></li><?php endforeach; ?></ul>
        </div>
    </section>
    <section class="oc-process"><div class="oc-wrap">
        <div class="oc-section-head"><div><span class="oc-tag"><?php $e($interface['quality'][0]); ?></span><h2><?php $e($interface['quality'][1]); ?><br><span><?php $e($interface['quality'][2]); ?></span></h2></div><p><?php $e($quality_intro); ?></p></div>
        <ol><?php foreach ($quality as [$title, $copy]): ?><li><h3><?php $e($title); ?></h3><p><?php $e($copy); ?></p></li><?php endforeach; ?></ol>
    </div></section>
    <section class="oc-principle oc-wrap" aria-labelledby="oc-principle-title"><div><h2 id="oc-principle-title"><?php $e($compact['trust'][0]); ?><br><span><?php $e($compact['trust'][1]); ?></span></h2></div><div><p><?php $e($compact['trust'][2]); ?></p></div></section>
    <section class="oc-faq oc-wrap">
        <div><span class="oc-tag"><?php $e($interface['faq'][0]); ?></span><h2><?php $e($interface['faq'][1]); ?><br><span><?php $e($interface['faq'][2]); ?></span></h2></div>
        <div class="oc-faq-list"><?php foreach ($page['faq'] as [$question, $answer]): ?><details><summary><?php $e($question); ?></summary><p><?php $e($answer); ?></p></details><?php endforeach; ?></div>
    </section>
</main>
<?php get_footer(); ?>
