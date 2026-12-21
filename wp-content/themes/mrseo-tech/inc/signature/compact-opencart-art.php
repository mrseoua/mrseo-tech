<?php if (!defined('ABSPATH')) exit; ?>
<figure class="oc-catalog oc-store-visual" aria-label="<?php echo esc_attr($visual[0]); ?>">
    <figcaption><strong>OpenCart <span>·</span> SEO <?php $e($locale === 'ru' ? 'каталога' : 'каталогу'); ?></strong><small><?php $e($visual[1]); ?></small></figcaption>
    <div class="oc-search oc-store-search"><span class="oc-search-icon" aria-hidden="true"></span><span><?php $e($visual[2]); ?></span><span class="oc-arrow" aria-hidden="true">↘</span></div>
    <div class="oc-store-connector"><span><?php $e($visual[3]); ?></span></div>
    <div class="oc-store-window">
        <div class="oc-store-top"><div class="oc-store-logo">Open<span>Cart</span></div><span class="oc-store-path"><?php $e($visual[4]); ?></span></div>
        <div class="oc-store-title"><div><small><?php $e($visual[5]); ?></small><strong><?php $e($visual[6]); ?></strong></div><span class="oc-store-check" aria-hidden="true">✓</span></div>
        <div class="oc-store-body">
            <div class="oc-store-filter"><b><?php $e($visual[7]); ?></b><span>☑ <?php $e($visual[8]); ?></span><span>□ <?php $e($visual[9]); ?></span><span class="oc-store-filter-note"><?php $e($visual[10]); ?></span></div>
            <div class="oc-store-products">
                <?php foreach ([11,12] as $i): ?><div class="oc-store-product"><div class="oc-machine<?php echo $i === 12 ? ' oc-machine-alt' : ''; ?>" aria-hidden="true"><i></i><b></b><em></em></div><strong><?php $e($visual[$i]); ?></strong><small><?php $e($visual[13]); ?></small></div><?php endforeach; ?>
            </div>
        </div>
        <div class="oc-store-url"><span><?php $e($visual[14]); ?></span><code><?php $e($visual[15]); ?></code></div>
    </div>
    <div class="oc-store-outcome"><?php foreach (array_slice($visual, 16) as $value): ?><span>✓ <?php $e($value); ?></span><?php endforeach; ?></div>
</figure>
