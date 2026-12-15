<?php if (!defined('ABSPATH')) exit; ?>
<figure class="msp-art msp-diagram msp-diagram--<?php echo esc_attr($layout); ?>" <?php if ($is_hero) echo 'data-signature-diagram="hero"'; ?>>
    <figcaption class="msp-art-label"><?php echo esc_html($diagram_title); ?></figcaption>
    <ol class="msp-diagram-steps">
        <?php foreach ($nodes as $i => [$label, $value]): ?>
            <li>
                <span class="msp-diagram-index" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span>
                <div>
                    <small><?php echo esc_html($label); ?></small>
                    <strong><?php echo esc_html($value); ?></strong>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
    <small class="msp-diagram-note"><?php echo esc_html($interface['illustration']); ?></small>
</figure>
