<?php
if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/md-service-content.php';
require_once __DIR__ . '/md-native-labels.php';

function mrseo_md_markets(): array {
    return ['md' => 'ro-MD'];
}

function mrseo_md_market(?string $locale = null): bool {
    return isset(mrseo_md_markets()[$locale ?? mrseo_locale()]);
}

function mrseo_md_editorial(string $market): array {
    if ($market === 'md') {
        return [
            '' => ['Agenție web pentru Republica Moldova', 'MrSeo.tech creează site-uri și magazine online, lucrează la SEO și gestionează Google Ads pentru firme din Republica Moldova.'],
            'about' => ['Despre MrSeo.tech în Republica Moldova', 'Cum lucrăm la distanță cu firmele din Republica Moldova, de la stabilirea cerințelor până la predare și verificare.'],
            'portfolio' => ['Cum pregătim proiectele pentru Republica Moldova', 'Vezi exemple de livrabile și de verificări pentru proiecte web, magazine online și promovare în Republica Moldova.'],
            'contact' => ['Contact pentru proiecte în Republica Moldova', 'Descrie proiectul tău din Republica Moldova. Spune ce vrei să schimbi, ce limbi folosești și în ce zone deservești clienți.'],
            'privacy' => ['Confidențialitate pentru vizitatorii din Republica Moldova', 'Află ce date folosește MrSeo.tech pentru a răspunde la cererile de proiect și cum ne poți contacta în legătură cu datele tale.'],
        ];
    }

    return [
        '' => ['Веб-студия для компаний в Молдове', 'MrSeo.tech разрабатывает сайты и интернет-магазины и настраивает SEO для компаний, которые работают с клиентами в Молдове.'],
        'about' => ['О MrSeo.tech для клиентов из Молдовы', 'Как MrSeo.tech работает дистанционно с компаниями в Молдове, согласует объём работ и передаёт сайт или результаты SEO.'],
        'portfolio' => ['Материалы проектов для бизнеса в Молдове', 'Примеры результатов работы и проверок для сайтов, интернет-магазинов и поискового продвижения в Молдове.'],
        'contact' => ['Контакты для проектов в Молдове', 'Расскажите о задаче компании в Молдове. Укажите, какие клиенты вам нужны, где вы их обслуживаете и на каком языке.'],
        'privacy' => ['Данные посетителей из Молдовы', 'Какие данные MrSeo.tech использует для обработки заявки из Молдовы и как с нами связаться по вопросам конфиденциальности.'],
    ];
}

function mrseo_md_service_page(?string $slug = null): ?array {
    return mrseo_md_services(mrseo_locale())[$slug ?? mrseo_slug()] ?? null;
}

/** Retired Russian Moldova URLs retain their exact Romanian Moldova equivalents. */
function mrseo_md_retired_target(string $path): ?string {
    $path = trim($path, '/');
    if ($path === 'md-ru') return 'md';
    if (!str_starts_with($path, 'md-ru/')) return null;
    $slug = substr($path, strlen('md-ru/'));
    $old = mrseo_md_editorial('md-ru') + mrseo_md_services('md-ru');
    $current = mrseo_md_editorial('md') + mrseo_md_services('md');
    return isset($old[$slug], $current[$slug]) ? 'md/' . $slug : null;
}

add_action('template_redirect', static function () {
    $path = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    if ($path !== 'md-ru' && !str_starts_with($path, 'md-ru/')) return;
    $target = mrseo_md_retired_target($path);
    if ($target !== null && in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'HEAD'], true)) {
        wp_safe_redirect(home_url('/' . $target . '/'), 301, 'MrSeo retired Moldova locale');
        exit;
    }
    nocache_headers();
    header('X-Robots-Tag: noindex, nofollow', true);
    wp_die('Pagina nu mai este disponibilă.', 'Pagina retrasă', ['response' => 410]);
}, -100);

function mrseo_md_route(): bool {
    $market = mrseo_locale();
    if (!mrseo_md_market($market)) return false;

    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/', '/');
    $slug = mrseo_slug();
    return $path === $market . ($slug === '' ? '' : '/' . $slug)
        && (isset(mrseo_md_editorial($market)[$slug]) || mrseo_md_service_page($slug) !== null);
}

function mrseo_md_service_route(): bool {
    return mrseo_md_route() && mrseo_md_service_page() !== null;
}

function mrseo_md_groups(): array {
    $ru = mrseo_locale() === 'md-ru';
    $groups = [
        'seo' => ['seo', 'SEO', []],
        'horoshop' => ['online-shop-development', $ru ? 'Интернет-магазины' : 'Magazine online', []],
        'sites' => ['website-design', $ru ? 'Создание сайтов' : 'Creare site-uri', []],
    ];
    if (!$ru) $groups = array_slice($groups, 0, 1, true) + ['ads' => ['google-ads', 'Google Ads', []]] + $groups;
    return $groups;
}

/** Keep the original five orbital slots. Additional nodes point to editorial pages. */
function mrseo_md_home_nodes(): array {
    $ru = mrseo_locale() === 'md-ru';
    return mrseo_md_groups() + [
        'ads' => ['contact', 'Контакты', []],
        'dev' => ['about', $ru ? 'О нас' : 'Despre noi', []],
    ];
}

function mrseo_md_home_node(string $key): array {
    [$slug, $label] = mrseo_md_home_nodes()[$key];
    return [$slug, $label, mrseo_md_service_page($slug)['description'] ?? mrseo_md_editorial(mrseo_locale())[$slug][1]];
}

function mrseo_md_privacy(string $market): array {
    if ($market === 'md') {
        return [
            'title' => mrseo_md_editorial($market)['privacy'][0],
            'desc' => mrseo_md_editorial($market)['privacy'][1],
            'lead' => 'Această pagină descrie ce date folosim atunci când iei legătura cu MrSeo.tech din Republica Moldova.',
            'sections' => [
                ['Datele din cerere', 'Formularul cere numele, adresa de e-mail și descrierea proiectului. Linkul către site este opțional. Evită să trimiți parole, date bancare sau documente de identitate.'],
                ['Cum folosim datele', 'Folosim datele pentru a răspunde, a discuta obiectivele și a pregăti o ofertă dacă o ceri. Solicitările din formular sunt păstrate într-un registru WordPress privat, accesibil administratorului. Folosim e-mailul pentru notificări și răspunsuri. Înregistrările din registrul WordPress privat sunt șterse după 90 de zile. Corespondența prin e-mail și copiile de rezervă au perioade de păstrare separate.'],
                ['Cum ne contactezi', 'Operatorul de date pentru MrSeo.tech este Anton Volodchenko, persoană fizică din Ucraina. Adresa oficială pentru solicitările de confidențialitate este mrseo.com.ua@gmail.com. În condițiile legii aplicabile, poți solicita accesul, rectificarea, ștergerea, restricționarea prelucrării sau portabilitatea datelor, te poți opune prelucrării și poți depune o plângere la autoritatea de supraveghere competentă.'],
            ],
            'label' => 'Confidențialitate',
            'form' => 'Folosim datele trimise ca să răspundem cererii. Detalii în pagina de',
            'cta' => 'Contactează-ne',
        ];
    }

    return [
        'title' => mrseo_md_editorial($market)['privacy'][0],
        'desc' => mrseo_md_editorial($market)['privacy'][1],
        'lead' => 'На этой странице описано, какие данные используются при обращении в MrSeo.tech из Молдовы.',
        'sections' => [
            ['Данные из заявки', 'Форма запрашивает имя, электронную почту и описание проекта. Ссылка на сайт необязательна. Не отправляйте пароли, банковские реквизиты и документы.'],
            ['Зачем нужны данные', 'Мы используем их, чтобы ответить, обсудить задачу и подготовить предложение по запросу. Заявки из формы сохраняются в закрытом журнале WordPress с доступом для администратора. Электронная почта используется для уведомлений о заявках и ответов. Записи в закрытом журнале WordPress удаляются через 90 дней. Для электронной переписки и резервных копий действуют отдельные сроки хранения.'],
            ['Вопросы о данных', 'Оператор персональных данных MrSeo.tech — Антон Володченко, физическое лицо, Украина. Официальный адрес для обращений: mrseo.com.ua@gmail.com. По применимому закону вы можете запросить доступ, исправление, удаление, ограничение обработки или перенос данных, возразить против обработки и подать жалобу в компетентный надзорный орган.'],
        ],
        'label' => 'Конфиденциальность',
        'form' => 'Мы используем данные, чтобы ответить на заявку. Подробнее:',
        'cta' => 'Связаться с нами',
    ];
}

add_action('init', static function () {
    foreach (mrseo_md_markets() as $market => $code) {
        $slugs = array_keys(mrseo_md_editorial($market) + mrseo_md_services($market));
        $slugs = array_values(array_filter($slugs));
        add_rewrite_rule("^$market/?$", "index.php?mrseo_lang=$market", 'top');
        add_rewrite_rule("^$market/(" . implode('|', $slugs) . ')/?$', "index.php?mrseo_lang=$market" . '&mrseo_service=$matches[1]', 'top');
    }
}, 12);

add_action('init', static function () {
    if (get_option('mrseo_md_service_rules_v2') !== 'ready') {
        flush_rewrite_rules(false);
        update_option('mrseo_md_service_rules_v2', 'ready', false);
    }
}, 44);

add_filter('pre_handle_404', static fn($pre) => mrseo_md_route() ? true : $pre, 135);
add_filter('redirect_canonical', static fn($url) => mrseo_md_route() ? false : $url, 135);
add_filter('template_include', static function ($template) {
    if (!mrseo_md_route()) return $template;
    $file = match (mrseo_slug()) {
        '' => 'home-uk-premium.php',
        'about' => 'about-localized.php',
        'contact' => 'contact-localized.php',
        'portfolio' => 'experience-uk.php',
        'privacy' => 'privacy-localized.php',
        'seo', 'google-ads' => 'premium-ua-interior.php',
        default => 'premium-ua-commercial.php',
    };
    return get_template_directory() . '/' . $file;
}, 210);

add_filter('pre_get_document_title', static function ($title) {
    if (!mrseo_md_route()) return $title;
    return mrseo_md_service_page()['title'] ?? mrseo_md_editorial(mrseo_locale())[mrseo_slug()][0] . ' | MrSeo.tech';
}, 210);

add_action('wp_head', static function () {
    if (!mrseo_md_route()) return;
    $market = mrseo_locale();
    $slug = mrseo_slug();
    $entry = mrseo_i18n_current_entry();
    if (!$entry) return;

    $offer = mrseo_md_service_page();
    $description = $offer['description'] ?? mrseo_md_editorial($market)[$slug][1];
    if ($slug !== 'privacy') echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => match ($slug) { 'about' => 'AboutPage', 'contact' => 'ContactPage', default => 'WebPage' },
        'url' => $entry['canonical'],
        'name' => wp_get_document_title(),
        'description' => $description,
        'inLanguage' => mrseo_md_markets()[$market],
    ];
    if ($offer) {
        $schema['mainEntity'] = [
            '@type' => 'Service',
            'name' => explode(' | ', $offer['title'])[0],
            'description' => $description,
            'url' => $entry['canonical'],
            'provider' => ['@type' => 'Organization', 'name' => 'MrSeo.tech', 'url' => home_url('/')],
            'areaServed' => ['@type' => 'Country', 'name' => 'Republic of Moldova', 'identifier' => 'MD'],
        ];
    }
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}, 6);

add_action('wp_enqueue_scripts', static function () {
    if (!mrseo_md_route()) return;
    if (in_array(mrseo_slug(), ['about', 'contact', 'portfolio', 'privacy'], true)) {
        mrseo_native_styles('mrseo-style', false);
    }
    if (in_array(mrseo_slug(), ['about', 'contact'], true)) {
        wp_enqueue_style('mrseo-md-editorial-finish', get_template_directory_uri() . '/assets/ua-nondev-premium-finish.css', ['mrseo-pue'], '1.0.0');
    }
    if (mrseo_md_service_route()) {
        $css = file_get_contents(get_template_directory() . '/assets/pl-final-cta-contrast.css');
        wp_add_inline_style('mrseo-style', str_replace('html[lang="pl"]',
            'html[lang="' . mrseo_md_markets()[mrseo_locale()] . '"]', $css));
    }
}, 999);
