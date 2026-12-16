<?php
if (!defined('ABSPATH')) exit;

$indicators = [
    ['Ключові запити', '+42%', 'M21 18.5a7 7 0 1 0-2.5 2.5L29 29'],
    ['Ліди з пошуку', '+61%', 'M7 28v-7m7 7V15m7 13V10m7 18V5'],
    ['Продажі', '+47%', 'M4 5h4l4 15h14l3-10H9m5 16h.1m10 0h.1'],
];
$trend = 'M 5 197 C 63 172 68 160 109 164 S 168 138 196 113 S 227 134 256 124 S 306 91 335 74 S 367 86 389 73 S 455 29 498 16';
?>
<figure class="signature-seo-figure">
    <div class="signature-seo-stage">
        <img src="<?php echo esc_url($assets . 'laptop.webp'); ?>"
            srcset="<?php echo esc_url($assets . 'laptop-768.webp'); ?> 768w, <?php echo esc_url($assets . 'laptop.webp'); ?> 1536w"
            sizes="(max-width: 950px) 100vw, (max-width: 1818px) 66vw, 1200px"
            alt="" width="1536" height="1024" fetchpriority="high" decoding="async">
        <svg class="signature-seo-projection" viewBox="0 0 1536 1024" preserveAspectRatio="xMidYMid meet" aria-hidden="true" focusable="false">
            <foreignObject x="0" y="0" width="1536" height="1024">
                <div xmlns="http://www.w3.org/1999/xhtml" class="signature-seo-dashboard">
                    <div class="signature-seo-dashboard-header">
                        <span class="signature-seo-dashboard-brand">MrSeo<span>.tech</span></span>
                        <span>SEO для бізнесу</span>
                    </div>
                    <div class="signature-seo-traffic">
                        <div class="signature-seo-traffic-label">
                            <span>Органічний трафік</span>
                            <strong class="signature-seo-value">+68%</strong>
                            <small>за 3 місяці</small>
                        </div>
                        <svg class="signature-seo-chart" viewBox="0 0 505 220" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="signature-seo-chart-fill" x1="0" x2="0" y2="1" gradientUnits="objectBoundingBox">
                                    <stop offset="0" stop-color="#b65f38" stop-opacity=".72"/>
                                    <stop offset="1" stop-color="#f5cfb1" stop-opacity=".12"/>
                                </linearGradient>
                            </defs>
                            <path d="M5 60H500 M5 110H500 M5 160H500 M5 210H500 M70 12V210 M150 12V210 M230 12V210 M310 12V210 M390 12V210 M470 12V210" fill="none" stroke="#aa7a5d" stroke-opacity=".14"/>
                            <path class="signature-seo-chart-area" d="<?php echo esc_attr($trend . ' V 210 H 5 Z'); ?>" fill="url(#signature-seo-chart-fill)"/>
                            <path class="signature-seo-chart-line" d="<?php echo esc_attr($trend); ?>" pathLength="1" fill="none" stroke="#a84522" stroke-width="4" stroke-linecap="round"/>
                            <circle class="signature-seo-chart-dot" cx="498" cy="16" r="7" fill="#fff9ef" stroke="#ba6339" stroke-width="2"/>
                        </svg>
                    </div>
                    <div class="signature-seo-indicators">
                        <?php foreach ($indicators as [$label, $value, $icon]): ?>
                            <div>
                                <svg viewBox="0 0 34 34" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><path d="<?php echo esc_attr($icon); ?>"/></svg>
                                <span><?php echo esc_html($label); ?></span>
                                <strong class="signature-seo-value"><?php echo esc_html($value); ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </foreignObject>
        </svg>
    </div>
    <figcaption>Ілюстративні показники · не результати клієнтів</figcaption>
</figure>
