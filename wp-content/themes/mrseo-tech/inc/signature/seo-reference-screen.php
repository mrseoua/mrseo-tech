<?php
if (!defined('ABSPATH')) exit;

$indicators = [
    ['Ключові слова', '128', 9, 'M21 18.5a7 7 0 1 0-2.5 2.5L29 29'],
    ['Видимість', '64', 7, 'M3 17s5-9 14-9 14 9 14 9-5 9-14 9S3 17 3 17Zm18 0a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
    ['Ліди', '53', 5, 'M17 16a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-9 12v-3a9 9 0 0 1 18 0v3M4 24v-2a5 5 0 0 1 3-5m23 7v-2a5 5 0 0 0-3-5'],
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
                        <span>Панель SEO</span><span class="signature-seo-dashboard-status">Демо</span>
                    </div>
                    <div class="signature-seo-display">
                        <div class="signature-seo-traffic">
                            <div class="signature-seo-traffic-label">
                                <span>Індекс трафіку</span>
                                <strong class="signature-seo-value" data-amplitude="10">72</strong>
                            </div>
                            <svg class="signature-seo-chart" viewBox="0 0 505 220" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="signature-seo-chart-fill" x1="0" x2="0" y1="0" y2="1" gradientUnits="objectBoundingBox">
                                        <stop offset="0" stop-color="#ffa84e" stop-opacity=".7"/>
                                        <stop offset="1" stop-color="#dd783e" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <path d="M5 60H500 M5 110H500 M5 160H500 M5 210H500 M70 12V210 M150 12V210 M230 12V210 M310 12V210 M390 12V210 M470 12V210" fill="none" stroke="#ffc395" stroke-opacity=".14"/>
                                <path d="<?php echo esc_attr($trend . ' V 210 H 5 Z'); ?>" fill="url(#signature-seo-chart-fill)"/>
                                <path class="signature-seo-chart-line" d="<?php echo esc_attr($trend); ?>" fill="none" stroke="#ffbd79" stroke-width="4" stroke-linecap="round"/>
                                <path class="signature-seo-chart-highlight" d="<?php echo esc_attr($trend); ?>" pathLength="100" fill="none" stroke="#fff1cf" stroke-width="6" stroke-linecap="round"/>
                                <circle class="signature-seo-chart-dot" cx="498" cy="16" r="6" fill="#fff6dc" stroke="#ffb661" stroke-width="3"/>
                            </svg>
                            <div class="signature-seo-subcharts">
                                <svg viewBox="0 0 240 52">
                                    <path d="M8 49h224" stroke="#f7bd85" stroke-opacity=".3"/>
                                    <?php foreach ([16, 23, 15, 29, 21, 31, 20, 35, 29, 38, 33, 44] as $index => $height): ?>
                                        <rect x="<?php echo esc_attr(14 + $index * 18); ?>" y="<?php echo esc_attr(49 - $height); ?>" width="5" height="<?php echo esc_attr($height); ?>" fill="#ec9e54"/>
                                    <?php endforeach; ?>
                                </svg>
                                <svg viewBox="0 0 52 52">
                                    <circle cx="26" cy="26" r="20" fill="none" stroke="#775237" stroke-width="8"/>
                                    <circle class="signature-seo-donut" cx="26" cy="26" r="20" fill="none" stroke="#ffb368" stroke-width="8" pathLength="100" stroke-dasharray="66 34"/>
                                </svg>
                            </div>
                        </div>
                        <div class="signature-seo-indicators">
                            <?php foreach ($indicators as [$label, $value, $amplitude, $icon]): ?>
                                <div>
                                    <svg viewBox="0 0 34 34" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="<?php echo esc_attr($icon); ?>"/></svg>
                                    <span><?php echo esc_html($label); ?></span>
                                    <strong class="signature-seo-value" data-amplitude="<?php echo esc_attr($amplitude); ?>"><?php echo esc_html($value); ?></strong>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </foreignObject>
        </svg>
    </div>
    <figcaption>
        Ілюстративні дані · не результати клієнтів
        <button class="signature-seo-motion" type="button" hidden>Призупинити анімацію</button>
    </figcaption>
</figure>
