<?php
if (!defined('ABSPATH')) exit;

/** Owner-approved visual prototype. Only an authenticated site administrator
 * may enable this preview. The public catalogue remains unchanged. */
function mrseo_global_nav_preview_enabled(): bool {
    return mrseo_locale() === 'uk' && isset($_GET['mrseo_navigation_preview'])
        && $_GET['mrseo_navigation_preview'] === '1'
        && is_user_logged_in() && current_user_can('manage_options');
}

function mrseo_global_nav_blueprint(): array {
    static $groups = null;
    if ($groups === null) $groups = json_decode(<<<'MRSEO_GLOBAL_NAV'
[
  [
    "seo",
    "SEO",
    "Пошукове просування та органічний трафік",
    [
      [
        "ПОШУКОВЕ ПРОСУВАННЯ",
        [
          [
            "Комплексне SEO",
            "seo"
          ],
          [
            "SEO інтернет-магазинів",
            "ecommerce-seo"
          ],
          [
            "SEO сайтів послуг",
            "service-business-seo"
          ],
          [
            "Локальне SEO",
            "local-seo"
          ],
          [
            "Міжнародне SEO",
            "international-seo"
          ]
        ]
      ],
      [
        "АУДИТ І КОНСАЛТИНГ",
        [
          [
            "Технічний SEO-аудит",
            "seo-audit"
          ],
          [
            "SEO-консалтинг",
            "seo-consulting"
          ],
          [
            "SEO при редизайні та міграції",
            "seo-relaunch"
          ]
        ]
      ],
      [
        "SEO ДЛЯ CMS",
        [
          [
            "SEO OpenCart",
            "opencart-seo"
          ],
          [
            "SEO WordPress",
            "wordpress-seo"
          ],
          [
            "SEO WooCommerce",
            "woocommerce-seo"
          ],
          [
            "SEO Shopify",
            "shopify-seo"
          ],
          [
            "SEO Хорошоп",
            "horoshop/seo"
          ]
        ]
      ],
      [
        "СПЕЦІАЛІЗОВАНІ ПОСЛУГИ",
        [
          [
            "GEO та AEO",
            "ai-search-optimization"
          ],
          [
            "White Label SEO",
            "white-label-seo"
          ]
        ]
      ]
    ]
  ],
  [
    "ads",
    "Google Ads",
    "Реклама, товарні кампанії та автоматизація",
    [
      [
        "РЕКЛАМНІ КАМПАНІЇ",
        [
          [
            "Ведення Google Ads",
            "google-ads"
          ],
          [
            "Пошукова реклама",
            "google-search-ads"
          ],
          [
            "Google Shopping",
            "google-shopping"
          ],
          [
            "Performance Max",
            "performance-max"
          ]
        ]
      ],
      [
        "ТОВАРНА РЕКЛАМА",
        [
          [
            "Google Merchant Center",
            "merchant-center"
          ],
          [
            "Оптимізація товарних фідів",
            "product-feed-optimization"
          ],
          [
            "Усунення блокувань Merchant Center",
            "merchant-center-help"
          ]
        ]
      ],
      [
        "ОПТИМІЗАЦІЯ",
        [
          [
            "Аудит Google Ads",
            "google-ads-audit"
          ],
          [
            "Налаштування конверсій",
            "ga4-conversions"
          ]
        ]
      ],
      [
        "АВТОМАТИЗАЦІЯ",
        [
          [
            "Google Ads API",
            "google-ads-api"
          ],
          [
            "Автоматизація Google Ads",
            "google-ads-automation"
          ]
        ]
      ]
    ]
  ],
  [
    "commerce",
    "Інтернет-магазини",
    "Розробка та комплексне обслуговування e-commerce",
    [
      [
        "OPENCART",
        [
          [
            "Створення магазинів OpenCart",
            "opencart-development"
          ],
          [
            "Доопрацювання OpenCart",
            "opencart-customization"
          ],
          [
            "Розробка модулів",
            "opencart-module-development"
          ],
          [
            "Оновлення OpenCart",
            "opencart-upgrade"
          ],
          [
            "Редизайн OpenCart",
            "opencart-redesign"
          ]
        ]
      ],
      [
        "WOOCOMMERCE",
        [
          [
            "Створення магазинів WooCommerce",
            "woocommerce-development"
          ],
          [
            "Доопрацювання WooCommerce",
            "woocommerce-customization"
          ],
          [
            "Розробка плагінів",
            "woocommerce-plugin-development"
          ]
        ]
      ],
      [
        "КАТАЛОГ І АВТОМАТИЗАЦІЯ",
        [
          [
            "Імпорт та експорт товарів",
            "product-import-export"
          ],
          [
            "Автоматизація каталогу",
            "catalog-automation"
          ],
          [
            "Синхронізація товарів і замовлень",
            "product-order-sync"
          ],
          [
            "Інтеграція CRM та ERP",
            "ecommerce-crm-erp"
          ]
        ]
      ],
      [
        "ТЕХНІЧНИЙ СУПРОВІД",
        [
          [
            "Виправлення помилок",
            "ecommerce-error-fixing"
          ],
          [
            "Встановлення та налаштування модулів",
            "ecommerce-module-installation"
          ],
          [
            "Оптимізація швидкості",
            "ecommerce-performance"
          ],
          [
            "Безпека та технічна підтримка",
            "ecommerce-maintenance"
          ]
        ]
      ]
    ]
  ],
  [
    "sites",
    "Створення сайтів",
    "Вебдизайн, WordPress та індивідуальні рішення",
    [
      [
        "ТИПИ САЙТІВ",
        [
          [
            "Корпоративні сайти",
            "corporate-websites"
          ],
          [
            "Сайти послуг",
            "service-websites"
          ],
          [
            "Landing Page",
            "landing-pages"
          ],
          [
            "Сайти-каталоги",
            "catalog-websites"
          ],
          [
            "Багатомовні сайти",
            "multilingual-websites"
          ]
        ]
      ],
      [
        "WORDPRESS",
        [
          [
            "Створення сайтів WordPress",
            "wordpress-development"
          ],
          [
            "Доопрацювання WordPress",
            "wordpress-customization"
          ],
          [
            "Розробка плагінів",
            "wordpress-plugin-development"
          ],
          [
            "Розробка тем",
            "wordpress-theme-development"
          ],
          [
            "Gutenberg та Elementor",
            "wordpress-page-builders"
          ]
        ]
      ],
      [
        "ДИЗАЙН",
        [
          [
            "Індивідуальний вебдизайн",
            "web-design"
          ],
          [
            "Редизайн сайтів",
            "website-redesign"
          ],
          [
            "Інтерактивні 3D-сайти",
            "interactive-3d-websites"
          ]
        ]
      ],
      [
        "ТЕХНІЧНИЙ СУПРОВІД",
        [
          [
            "Виправлення помилок",
            "wordpress-error-fixing"
          ],
          [
            "Core Web Vitals та прискорення",
            "website-speed-security"
          ],
          [
            "Безпека та захист сайтів",
            "wordpress-security"
          ],
          [
            "Відновлення після зламу",
            "wordpress-malware-recovery"
          ],
          [
            "Технічна підтримка",
            "website-maintenance"
          ]
        ]
      ]
    ]
  ],
  [
    "dev",
    "Веброзробка",
    "Бізнес-системи, інтеграції, AI та мобільні застосунки",
    [
      [
        "БІЗНЕС-СИСТЕМИ",
        [
          [
            "Автоматизація бізнесу",
            "business-automation"
          ],
          [
            "CRM для бізнесу",
            "crm-development"
          ],
          [
            "Вебзастосунки",
            "web-applications"
          ],
          [
            "Дашборди та звітність",
            "business-dashboards"
          ],
          [
            "Особисті кабінети клієнтів",
            "client-portals"
          ],
          [
            "B2B-портали",
            "b2b-portals"
          ]
        ]
      ],
      [
        "ІНТЕГРАЦІЇ Й ФУНКЦІОНАЛ",
        [
          [
            "Розробка та інтеграція API",
            "api-integrations"
          ],
          [
            "Парсинг і синхронізація даних",
            "data-parsing"
          ],
          [
            "Інтеграція платіжних систем",
            "payment-integration"
          ],
          [
            "Індивідуальне програмне забезпечення",
            "custom-software"
          ]
        ]
      ],
      [
        "ШТУЧНИЙ ІНТЕЛЕКТ",
        [
          [
            "AI-агенти для бізнесу",
            "ai-agents"
          ],
          [
            "Розробка чат-ботів",
            "chatbot-development"
          ],
          [
            "MCP-інтеграції",
            "mcp-integrations"
          ],
          [
            "Автоматизація SEO",
            "seo-automation"
          ],
          [
            "Автоматизація обробки даних",
            "data-automation"
          ]
        ]
      ],
      [
        "МОБІЛЬНІ ЗАСТОСУНКИ",
        [
          [
            "Мобільні застосунки для iOS та Android",
            "mobile-app-development"
          ],
          [
            "Застосунок для інтернет-магазину",
            "ecommerce-mobile-apps"
          ],
          [
            "Застосунок для команди",
            "corporate-mobile-apps"
          ],
          [
            "PWA-застосунки",
            "pwa-development"
          ]
        ]
      ],
      [
        "АНАЛІТИКА ТА CLOUD",
        [
          [
            "Google Analytics 4",
            "analytics"
          ],
          [
            "Google Tag Manager",
            "google-tag-manager"
          ],
          [
            "BigQuery",
            "bigquery"
          ],
          [
            "Google Cloud",
            "google-cloud"
          ]
        ]
      ]
    ]
  ]
]
MRSEO_GLOBAL_NAV
    , true, 512, JSON_THROW_ON_ERROR);
    return $groups;
}

/** Candidate slugs are planning identifiers, never links until present in the
 * canonical registry. Keep retired routes and foreign market fallbacks out. */
function mrseo_global_nav_model(): array {
    $inventory = [];
    foreach (mrseo_i18n_inventory() as $entry) {
        if ($entry['language'] === 'uk') $inventory[$entry['slug']] = $entry['canonical'];
    }
    $groups = mrseo_global_nav_blueprint();
    $used = [];
    foreach ($groups as &$group) {
        foreach ($group[3] as &$section) {
            foreach ($section[1] as &$item) {
                $slug = $item[1];
                $item[2] = $inventory[$slug] ?? null;
                if ($item[2] !== null) $used[$slug] = true;
            }
            unset($item);
        }
        unset($section);
    }
    unset($group);
    // Preserve all existing Ukrainian menu destinations, even where the
    // proposed taxonomy does not yet contain the legacy label.
    $remaining = [];
    foreach (mrseo_ua_menu_groups() as $legacy) {
        $key = $legacy['key'];
        if (!in_array($key, ['seo','ads','horoshop','sites','dev'], true)) continue;
        $parent = $legacy['parent'];
        $rows = [[$parent, $legacy['title']]];
        foreach (mrseo_ua_visible_menu_sections($key) as $section) {
            foreach ($section['items'] as $item) {
                $path = trim((string) parse_url($item['url'], PHP_URL_PATH), '/');
                $rows[] = [$path, $item['label']];
            }
        }
        foreach ($rows as [$slug,$label]) {
            if (!isset($inventory[$slug]) || isset($used[$slug])) continue;
            $dest = $key === 'horoshop'
                ? (in_array($slug,['horoshop/ads','horoshop/feeds'],true) ? 'ads' : 'seo') : $key;
            $remaining[$dest][] = [$label, $slug, $inventory[$slug]];
            $used[$slug] = true;
        }
    }
    foreach ($groups as &$group) {
        if (!empty($remaining[$group[0]])) $group[3][] = ['ЧИННІ ПОСЛУГИ', $remaining[$group[0]]];
    }
    unset($group);
    return $groups;
}

function mrseo_global_nav_icon(string $key): string {
    $paths = [
        'seo'=>'<circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/>',
        'ads'=>'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        'commerce'=>'<path d="M2 3h3l3 12h12l2-8H6"/><circle cx="9" cy="20" r="1"/><circle cx="19" cy="20" r="1"/>',
        'sites'=>'<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 22h8m-4-4v4"/>',
        'dev'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-2-15-4 18"/>',
    ];
    return '<svg class="mgn-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$paths[$key].'</svg>';
}

function mrseo_render_global_nav_preview(): void {
    $groups = mrseo_global_nav_model();
    $pending = 0;
    foreach ($groups as $group) foreach ($group[3] as $section) foreach ($section[1] as $item) if ($item[2] === null) $pending++;
    echo '<div class="mrseo-mega mrseo-mega--catalog mrseo-global-nav" data-global-navigation data-ua-mega="v5">';
    echo '<div class="mgn-layout"><div class="mgn-sidebar" aria-label="Напрями послуг">';
    foreach ($groups as [$key,$title,$description,$sections]) {
        $count = array_sum(array_map(static fn($section)=>count($section[1]),$sections));
        echo '<button type="button" class="mgn-tab" id="mgn-tab-'.esc_attr($key).'" data-mgn-tab="'.esc_attr($key).'" aria-controls="mgn-panel-'.esc_attr($key).'">'
            .mrseo_global_nav_icon($key).'<span class="mgn-tab-copy"><strong>'.esc_html($title).'</strong><small>'.esc_html((string)$count).' послуг</small></span><span class="mgn-chevron" aria-hidden="true">›</span></button>';
    }
    echo '</div><div class="mgn-panels">';
    foreach ($groups as [$key,$title,$description,$sections]) {
        echo '<section class="mgn-panel" id="mgn-panel-'.esc_attr($key).'" data-mgn-panel="'.esc_attr($key).'" aria-labelledby="mgn-tab-'.esc_attr($key).'">';
        echo '<div class="mgn-heading">'.mrseo_global_nav_icon($key).'<h2>'.esc_html($title).'</h2></div><p class="mgn-description">'.esc_html($description).'</p><div class="mgn-grid">';
        foreach ($sections as [$heading,$items]) {
            echo '<section class="mgn-card"><h3>'.esc_html($heading).'</h3><ul>';
            foreach ($items as [$label,$slug,$url]) {
                echo '<li>';
                if ($url !== null) echo '<a class="mgn-service" href="'.esc_url($url).'"><span>'.esc_html($label).'</span><span aria-hidden="true">↗</span></a>';
                else echo '<span class="mgn-service mgn-planned" data-planned-service="'.esc_attr($slug).'"><span>'.esc_html($label).'</span><span aria-hidden="true">↗</span></span>';
                echo '</li>';
            }
            echo '</ul></section>';
        }
        echo '</div></section>';
    }
    echo '</div></div><div class="mgn-footer"><div><strong>Маєте нестандартне завдання?</strong><p>Розкажіть нам про свій проєкт.</p></div><a href="'.esc_url(mrseo_i18n_exact_url('uk','contact')).'">Обговорити проєкт ↗</a></div>';
    echo '<p class="mgn-preview-note">Передперегляд адміністратора. '.esc_html((string)$pending).' послуг ще не мають активних посадкових сторінок; їхні назви показані без посилань.</p></div>';
}
