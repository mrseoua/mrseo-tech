<?php
/** The approved Ukrainian SEO composition for the dedicated Signature preview. */
if (!defined('ABSPATH')) exit;

$assets = get_template_directory_uri() . '/assets/signature-seo/';
$approach = [
    ['target', 'Зростання трафіку та продажів', 'Залучаємо відвідувачів, які шукають ваші товари та послуги.'],
    ['bars', 'Прозора і вимірювана ефективність', 'Узгоджені KPI, регулярні звіти та зрозуміла динаміка пошуку.'],
    ['shield', 'Якість і надійність', 'Перевіряємо зміни та дотримуємося рекомендацій пошукових систем.'],
    ['layers', 'Комплексний підхід', 'Поєднуємо стратегію, технічну оптимізацію, контент і розвиток авторитету сайту.'],
];
$steps = [
    ['Аналіз і стратегія', 'Аудит сайту, ніші та конкурентів. Погоджуємо пріоритети SEO.'],
    ['Оптимізація', 'Виправляємо технічні проблеми та вдосконалюємо структуру й контент.'],
    ['Просування', 'Розвиваємо тематичні сторінки, внутрішні посилання й авторитет сайту.'],
    ['Результат і розвиток', 'Відстежуємо трафік і звернення та коригуємо план робіт.'],
];
add_action('wp_enqueue_scripts', static function () {
    wp_enqueue_style('mrseo-signature-seo-reference', get_template_directory_uri() . '/assets/signature-seo/reference.css', ['mrseo-style'], '1.0.0');
}, 1300);

get_header();
?>
<main id="main-content" class="signature-seo" data-signature-preview="seo" data-signature-reference>
    <section class="signature-seo-hero" aria-labelledby="signature-seo-heading">
        <div class="signature-seo-wrap signature-seo-hero-inner">
            <div class="signature-seo-copy">
                <div class="signature-seo-label"><span>SEO</span> Комплексне просування бізнесу</div>
                <h1 id="signature-seo-heading">Комплексне SEO<br>для зростання<br>вашого бізнесу</h1>
                <p>Стратегічне просування для зростання органічного трафіку, якісних звернень і продажів.</p>
                <a class="signature-seo-cta" href="<?php echo esc_url($contact); ?>">Обговорити проєкт <span aria-hidden="true">→</span></a>
            </div>
        </div>
        <?php require __DIR__ . '/seo-reference-screen.php'; ?>
    </section>

    <div class="signature-seo-landscape">
        <img class="signature-seo-mountains" src="<?php echo esc_url($assets . 'mountains.webp'); ?>" alt="" width="1536" height="276" decoding="async" loading="lazy">
        <section class="signature-seo-approach signature-seo-wrap" aria-labelledby="signature-seo-approach">
            <div class="signature-seo-section-heading">
                <p>Наш підхід</p>
                <h2 id="signature-seo-approach">Результатне SEO для стійкого зростання</h2>
            </div>
            <?php foreach ($approach as [$icon, $title, $description]): ?>
                <article class="signature-seo-card">
                    <img src="<?php echo esc_url($assets . $icon . '.webp'); ?>" alt="" width="320" height="180" decoding="async" loading="lazy">
                    <h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($description); ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="signature-seo-process signature-seo-wrap" aria-labelledby="signature-seo-process">
            <div class="signature-seo-section-heading">
                <p>Процес роботи</p>
                <h2 id="signature-seo-process">Від аудиту до зростання бізнес-результатів</h2>
            </div>
            <ol class="signature-seo-steps">
                <?php foreach ($steps as $index => [$title, $description]): ?>
                    <li>
                        <span class="signature-seo-step-number" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                        <h3><?php echo esc_html($title); ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>
    </div>

    <section class="signature-seo-wrap signature-seo-details" aria-labelledby="signature-seo-services">
        <div class="signature-seo-section-heading">
            <p><?php echo esc_html($page['intro'][0]); ?></p>
            <h2 id="signature-seo-services">Від технічного аудиту до розвитку сайту</h2>
        </div>
        <div class="signature-seo-detail-grid">
            <?php foreach ($page['sections'] as [$label, $title, $description, $slug, $link, $scene]): ?>
                <article>
                    <p class="signature-seo-kicker"><?php echo esc_html($label); ?></p>
                    <h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($description); ?></p>
                    <?php if ($url = mrseo_signature_service_link($slug, $locale)): ?>
                        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($link); ?> <span aria-hidden="true">→</span></a>
                    <?php endif; ?>
                    <?php foreach ($page['secondary_links'][$scene] ?? [] as [$extra_path, $extra_label]): ?>
                        <?php if ($url = mrseo_signature_service_link($extra_path, $locale)): ?>
                            <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($extra_label); ?> <span aria-hidden="true">→</span></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="signature-seo-wrap signature-seo-quality" aria-labelledby="signature-seo-quality">
        <div class="signature-seo-section-heading">
            <p><?php echo esc_html($interface['quality'][0]); ?></p>
            <h2 id="signature-seo-quality"><?php echo esc_html($interface['quality'][1] . ' ' . $interface['quality'][2]); ?></h2>
            <p class="signature-seo-quality-intro"><?php echo esc_html($quality_intro); ?></p>
        </div>
        <ul>
            <?php foreach ($quality as [$title, $description]): ?>
                <li><strong><?php echo esc_html($title); ?></strong><p><?php echo esc_html($description); ?></p></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="signature-seo-wrap signature-seo-faq" aria-labelledby="signature-seo-faq">
        <div class="signature-seo-section-heading">
            <p><?php echo esc_html($interface['faq'][0]); ?></p>
            <h2 id="signature-seo-faq"><?php echo esc_html($interface['faq'][1] . ' ' . $interface['faq'][2]); ?></h2>
        </div>
        <div>
            <?php foreach ($page['faq'] as [$question, $answer]): ?>
                <details><summary><?php echo esc_html($question); ?></summary><p><?php echo esc_html($answer); ?></p></details>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="signature-seo-wrap signature-seo-final" aria-labelledby="signature-seo-contact">
        <div>
            <h2 id="signature-seo-contact"><?php echo esc_html($page['final'][0] . ' ' . $page['final'][1]); ?></h2>
            <p><?php echo esc_html($page['final'][2]); ?></p>
        </div>
        <a class="signature-seo-cta" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($interface['contact']); ?> <span aria-hidden="true">→</span></a>
    </section>
</main>
<?php get_footer(); ?>
