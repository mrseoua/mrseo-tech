<?php
/**
 * Premium five-service homepage directory, UK English localisation; preserve the approved UA directory layout.
 * Earth hero, global header/footer and non-home locales are intentionally unchanged.
 * Illustrations are HTML/CSS interface studies, not screenshots or real campaign statistics.
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/home-service-sublinks.php';
$services = [
 ['key'=>'seo','number'=>'01','kicker'=>'SEARCH','name'=>'SEO','slug'=>'seo',
  'copy'=>'Are competitors more visible on Google? Our SEO services identify search demand, indexing barriers and service pages that need improvement.',
  'link'=>'Explore SEO'],
 ['key'=>'ads','number'=>'02','kicker'=>'GOOGLE ADS','name'=>'Google Ads','slug'=>'google-ads',
  'copy'=>'Spending on PPC without knowing what works? Our Google Ads management connects campaigns, product feeds and genuine enquiries or orders.',
  'link'=>'Explore Google Ads'],
 ['key'=>'commerce','number'=>'03','kicker'=>'ECOMMERCE','name'=>'Ecommerce','slug'=>'online-shop-development',
  'copy'=>'Need an online shop or more orders from your existing store? We build and improve ecommerce websites, including Shopify and WooCommerce, with a clear catalogue and checkout journey.',
  'link'=>'Explore ecommerce'],
 ['key'=>'sites','number'=>'04','kicker'=>'WEBSITES','name'=>'Web Design','slug'=>'website-design',
  'copy'=>'Need a website that turns interest into enquiries? We design clear service websites, landing pages and corporate websites around your customers.',
  'link'=>'Explore web design'],
 ['key'=>'dev','number'=>'05','kicker'=>'DEVELOPMENT','name'=>'Web Development','slug'=>'web-development',
  'copy'=>'Manual work and disconnected systems slowing you down? We build bespoke web applications, API integrations and business automation around your workflows.',
  'link'=>'Explore development']
];
?>
<section class="hsix" id="pt-development" aria-labelledby="hsix-heading">
 <div class="hsix-shell">
  <div class="hsix-heading">
   <div><span class="hsix-heading-rule" aria-hidden="true"></span><h2 id="hsix-heading">MrSeo.tech services</h2></div>
   <p>Five connected disciplines. Solutions for your business.</p>
  </div>
  <div class="hsix-grid">
   <?php foreach ($services as $service):
    $key=$service['key'];
   ?>
   <article class="hsix-card hsix-card--<?php echo esc_attr($key);?>">
    <div class="hsix-card-header">
     <span class="hsix-kicker"><?php echo esc_html($service['number'].' / '.$service['kicker']);?></span>
     <h3><?php echo esc_html($service['name']);?></h3>
    </div>
    <div class="hsix-browser" role="img" aria-label="<?php echo esc_attr('Illustrative interface for '.$service['name'].', not client data');?>">
     <div class="hsix-browser-top"><span class="hsix-dots" aria-hidden="true"><i></i><i></i><i></i></span><span class="hsix-browser-label"><?php echo esc_html([
      'seo'=>'SEARCH / VISIBILITY','ads'=>'PPC CAMPAIGNS','commerce'=>'SHOP / CATALOGUE',
      'horoshop'=>'SHOP / CATALOGUE','dev'=>'DEVELOPMENT / INTEGRATIONS','sites'=>'WEBSITE / RESPONSIVE'
     ][$key]);?></span></div>
     <div class="hsix-browser-screen" aria-hidden="true">
      <?php if($key==='seo'):?>
       <div class="hsix-search"><span>⌕</span> your business <b>↗</b></div>
       <div class="hsix-serp"><small>example.com / services</small><i class="hsix-line hsix-line--blue"></i><i class="hsix-line hsix-line--mint"></i><i class="hsix-line hsix-line--gray"></i></div>
       <div class="hsix-serp hsix-serp--second"><small>example.com / solutions</small><i class="hsix-line hsix-line--pale"></i><i class="hsix-line hsix-line--gray"></i></div>
      <?php elseif($key==='ads'):?>
       <div class="hsix-ads-label"><span class="hsix-gads-symbol"><i></i><i></i><i></i></span><strong>Campaigns</strong><span class="hsix-live-dot"></span></div>
       <svg class="hsix-chart" viewBox="0 0 300 100" preserveAspectRatio="none" focusable="false" aria-hidden="true"><path d="M0 99V77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3 V99Z" fill="#e0efed"/><path d="M0 77 C35 70 50 69 65 54 S110 51 133 47 S170 16 192 24 S235 35 256 14 S285 12 300 3" fill="none" stroke="#158eb2" stroke-width="3" stroke-linecap="round"/><circle cx="192" cy="24" r="5" fill="#fff" stroke="#158eb2" stroke-width="2"/></svg>
       <div class="hsix-metrics"><span>Clicks</span><span>Enquiries</span><span>Cost</span><span>ROAS</span></div>
      <?php elseif($key==='commerce'):?>
       <div class="hsix-shop-screen"><div class="hsix-shop-sidebar"><strong class="hsix-gb-shop-wordmark">STORE</strong><i></i><i></i><i></i><i></i></div><div class="hsix-shop-list"><strong>Store catalogue</strong><div><i class="hsix-folder"></i><span>Categories</span><b>✓</b></div><div><i class="hsix-folder"></i><span>Products</span><b>✓</b></div><div><i class="hsix-folder"></i><span>Filters</span><b>✓</b></div><div><i class="hsix-gear">✦</i><span>SEO settings</span><b>✓</b></div></div></div>
      <?php elseif($key==='dev'):?>
       <div class="hsix-dev-screen"><div class="hsix-code"><span>01&nbsp; <b>const</b> project = {</span><span>02&nbsp; &nbsp; crm: <em>true</em>,</span><span>03&nbsp; &nbsp; api: <em>'connected'</em>,</span><span>04&nbsp; &nbsp; payment: <em>true</em>,</span><span>05&nbsp; &nbsp; workflows: [</span><span>06&nbsp; &nbsp; &nbsp; <em>'automation'</em></span><span>07&nbsp; &nbsp; ]</span><span>08&nbsp; }</span></div><div class="hsix-dev-panel"><i></i><div><span>Portal</span><b></b></div><div><span>CRM / API</span><b></b></div><div><span>Payments</span><b></b></div></div></div>
      <?php else:?>
       <div class="hsix-site-screen"><div class="hsix-site-window"><div class="hsix-site-menu"><i></i><i></i><i></i></div><div class="hsix-site-main"><div><strong></strong><span></span><span></span><b></b></div><i class="hsix-landscape"></i></div></div><div class="hsix-device hsix-device--tablet"><i></i><span></span><b></b></div><div class="hsix-device hsix-device--phone"><i></i><span></span><b></b></div></div>
      <?php endif;?>
     </div>
    </div>
    <div class="hsix-card-footer">
     <p><?php echo esc_html($service['copy']);?></p>
     <?php $subgroups=mrseo_en_gb_premium_sections($key); ?>
     <details class="hsix-subservices" name="hsix-subservices">
      <summary aria-label="<?php echo esc_attr('Show services: '.$service['name']);?>"><span>View services</span><span class="hsix-sub-chevron" aria-hidden="true">⌄</span></summary>
      <div class="hsix-subpanel">
       <?php foreach($subgroups as $subgroup):?>
       <div class="hsix-subgroup">
        <strong><?php echo esc_html($subgroup['title']);?></strong>
        <ul>
         <?php foreach($subgroup['items'] as $sub):?>
         <li><a href="<?php echo esc_url($sub['url']);?>"><?php echo esc_html($sub['label']);?><span aria-hidden="true">↗</span></a></li>
         <?php endforeach;?>
        </ul>
       </div>
       <?php endforeach;?>
      </div>
     </details>
    </div>
   </article>
   <?php endforeach;?>
   <aside class="hsix-cta" aria-labelledby="hsix-cta-title">
    <div class="hsix-cta-orbit hsix-cta-orbit--one" aria-hidden="true"></div>
    <div class="hsix-cta-orbit hsix-cta-orbit--two" aria-hidden="true"></div>
    <div class="hsix-cta-content">
     <span class="hsix-cta-kicker"><span aria-hidden="true">↗</span> NOT JUST SERVICES. A SOLUTION TO YOUR PROBLEM.</span>
     <h3 id="hsix-cta-title">A challenge?<br><em>We'll find a solution.</em></h3>
     <p>Too few enquiries, PPC that does not pay off, poor search visibility or a new product to build? We start with the cause, not a sales pitch.</p>
     <a href="<?php echo esc_url(mrseo_i18n_exact_url('en','contact'));?>">Tell us about your project <span aria-hidden="true">↗</span></a>
    </div>
   </aside>
  </div>
 </div>
</section>
