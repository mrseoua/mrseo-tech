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
$principles = [
    ['coins', 'Справедлива вартість'],
    ['handshake', 'Відкриті домовленості'],
    ['shield', 'Відповідальність за якість'],
];
$methods = [
    ['Технічна оптимізація', 'Перевіряємо сканування, індексацію та швидкість. Визначаємо, що виправити насамперед.', 'tech', 'M8 5 2 12l6 7m8-14 6 7-6 7m-3-16-2 18'],
    ['Семантика, структура та контент', 'Групуємо запити за наміром і плануємо сторінки, заголовки та метатеги.', 'structure', 'm2 8 10-5 10 5-10 5-10-5Zm0 5 10 5 10-5M2 18l10 5 10-5'],
    ['Локальне SEO', 'Узгоджуємо дані про компанію на сайті, в профілі Google та на картах.', 'local', 'M20 9c0 6-8 12-8 12S4 15 4 9a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z'],
    ['Міжнародне SEO', 'Перевіряємо мовні версії, hreflang і відповідність сторінок місцевому попиту.', 'international', 'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM2 12h20M12 2c6 5 6 15 0 20-6-5-6-15 0-20Z'],
    ['SEO для магазинів і CMS', 'Налаштовуємо категорії, фільтри та сторінки товарів у WordPress, OpenCart і Хорошопі.', 'store', 'M2 3h3l3 11h11l3-8H6m2 12h11M9 21h.1m9 0h.1'],
    ['Аналітика та автоматизація через API', 'Збираємо дані Search Console і GA4 через API та налаштовуємо сповіщення про зміни.', 'analytics', 'M3 20v-5h3v5Zm7 0V9h3v11Zm7 0V4h3v16Z'],
    ['GEO · видимість у відповідях ШІ', 'Уточнюємо факти про компанію та додаємо джерела, які можна перевірити.', '', 'M12 2v4m0 12v4M2 12h4m12 0h4M12 6c0 3-3 6-6 6 3 0 6 3 6 6 0-3 3-6 6-6-3 0-6-3-6-6Z'],
    ['AEO · відповіді на запитання', 'Даємо короткі відповіді на реальні запитання та додаємо структуровані дані там, де це доречно.', '', 'M3 4h18v13H9l-6 4V4Zm6 5h6m-6 4h4'],
];
$method_topics = ['seo-audit' => 'tech', 'ecommerce-seo' => 'store', 'service-business-seo' => 'structure', 'international-seo' => 'international'];
$method_links = [];
foreach ($page['sections'] as [, , , $slug, $label]) {
    $method_links[$method_topics[$slug]][] = [$slug, $label];
}
$method_links['local'] = $page['secondary_links']['structure'] ?? [];
add_action('wp_enqueue_scripts', static function () {
    $assets = get_template_directory_uri() . '/assets/signature-seo/';
    wp_enqueue_style('mrseo-signature-seo-reference', $assets . 'reference.css', ['mrseo-style'], '1.2.0');
    wp_enqueue_script('mrseo-signature-seo-metrics', $assets . 'metrics.js', [], '1.1.0', true);
}, 1300);

get_header();
?>
<main id="main-content" class="signature-seo" data-signature-preview="seo" data-signature-reference>
    <section class="signature-seo-hero" aria-labelledby="signature-seo-heading">
        <div class="signature-seo-wrap signature-seo-hero-inner">
            <div class="signature-seo-copy">
                <div class="signature-seo-label"><span>SEO</span> / Просування бізнесу</div>
                <h1 id="signature-seo-heading">SEO, яке приводить клієнтів, а не просто трафік<span class="signature-seo-period">.</span></h1>
                <p>Допомагаємо бізнесу бути помітним у пошуку: виправляємо технічні проблеми, вдосконалюємо структуру й контент та розвиваємо локальну й міжнародну видимість.</p>
                <div class="signature-seo-ctas">
                    <a class="signature-seo-cta" href="<?php echo esc_url($contact); ?>">Обговорити завдання <span aria-hidden="true">→</span></a>
                    <a class="signature-seo-cta signature-seo-cta--secondary" href="#signature-seo-services">Подивитися послуги</a>
                </div>
            </div>
        </div>
        <?php require __DIR__ . '/seo-reference-screen.php'; ?>
    </section>

    <div class="signature-seo-content">
        <section class="signature-seo-principles signature-seo-wrap" aria-labelledby="signature-seo-principles">
            <div class="signature-seo-principles-copy">
                <h2 id="signature-seo-principles">Без гучних обіцянок.<br>Без зайвих витрат.</h2>
                <p>Пояснюємо, які роботи потрібні сайту, погоджуємо обсяг і вартість до старту та показуємо, як перевірити результат.</p>
            </div>
            <ul class="signature-seo-principles-list">
                <?php foreach ($principles as [$icon, $title]): ?>
                    <li class="signature-seo-card">
                        <img src="<?php echo esc_url($assets . $icon . '-alpha.webp'); ?>" alt="" width="320" height="180" decoding="async" loading="lazy">
                        <h3><?php echo esc_html($title); ?></h3>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section class="signature-seo-approach signature-seo-wrap" aria-labelledby="signature-seo-approach">
            <h2 id="signature-seo-approach">Наш підхід</h2>
            <?php foreach ($approach as [$icon, $title, $description]): ?>
                <article class="signature-seo-card">
                    <img src="<?php echo esc_url($assets . $icon . '-alpha.webp'); ?>" alt="" width="320" height="180" decoding="async" loading="lazy">
                    <h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($description); ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="signature-seo-process signature-seo-wrap" aria-labelledby="signature-seo-process">
            <h2 id="signature-seo-process">Процес роботи</h2>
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

        <section class="signature-seo-wrap signature-seo-details" aria-labelledby="signature-seo-services">
            <div class="signature-seo-section-heading">
                <p>Сучасні методи SEO</p>
                <h2 id="signature-seo-services">Комплексне просування сайту сучасними методами.</h2>
            </div>
            <div class="signature-seo-detail-grid">
                <?php foreach ($methods as [$title, $description, $topic, $icon]): ?>
                    <article>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.55" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr($icon); ?>"/></svg>
                        <h3><?php echo esc_html($title); ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                        <?php if (!empty($method_links[$topic])): ?>
                            <div class="signature-seo-method-links">
                                <?php foreach ($method_links[$topic] as [$path, $label]): ?>
                                    <?php if ($url = mrseo_signature_service_link($path, $locale)): ?>
                                        <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?> <span aria-hidden="true">→</span></a>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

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
            <h2 id="signature-seo-contact">Обговоримо ваш проєкт?</h2>
            <p>Надішліть адресу сайту й опишіть завдання. Запропонуємо, з чого почати.</p>
        </div>
        <a class="signature-seo-cta" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($interface['contact']); ?> <span aria-hidden="true">→</span></a>
    </section>
</main>
<?php get_footer(); ?>
