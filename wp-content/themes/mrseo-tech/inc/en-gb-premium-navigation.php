<?php
if(!defined('ABSPATH'))exit;
/** Five UK service families: only existing real en-GB routes. */
function mrseo_en_gb_premium_groups(){return json_decode(<<<'MRSEO_GB_PREMIUM_NAV'
{
  "seo": [
    [
      "Search optimisation",
      [
        [
          "local-seo",
          "Local SEO services"
        ],
        [
          "technical-seo",
          "Technical SEO services"
        ],
        [
          "shopify-seo",
          "Shopify SEO"
        ],
        [
          "ecommerce-seo",
          "Ecommerce SEO services"
        ],
        [
          "service-business-seo",
          "SEO for service businesses"
        ],
        [
          "international-seo",
          "International SEO"
        ],
        [
          "seo-audit",
          "SEO audit services"
        ]
      ]
    ],
    [
      "AI search and agency partners",
      [
        [
          "ai-search-optimization",
          "AI SEO & GEO"
        ],
        [
          "white-label-seo",
          "White label SEO"
        ]
      ]
    ]
  ],
  "ads": [
    [
      "PPC management",
      [
        [
          "google-search-ads",
          "Paid search management"
        ],
        [
          "google-ads-audit",
          "Google Ads audit"
        ],
        [
          "performance-max",
          "Performance Max management"
        ],
        [
          "google-shopping",
          "Google Shopping management"
        ],
        [
          "local-google-ads",
          "Local PPC management"
        ]
      ]
    ],
    [
      "Measurement",
      [
        [
          "ga4-conversions",
          "GA4 conversion tracking"
        ],
        [
          "analytics",
          "Marketing analytics"
        ]
      ]
    ]
  ],
  "commerce": [
    [
      "Online shops",
      [
        [
          "woocommerce-shopify-stores",
          "Shopify & WooCommerce development"
        ],
        [
          "store-conversion",
          "Conversion rate optimisation"
        ],
        [
          "store-migration",
          "Online shop migration"
        ],
        [
          "catalog-automation",
          "Catalogue automation"
        ],
        [
          "merchant-center-help",
          "Merchant Center support"
        ]
      ]
    ]
  ],
  "sites": [
    [
      "Website design",
      [
        [
          "local-business-websites",
          "Small business web design"
        ],
        [
          "service-websites",
          "Websites for service businesses"
        ],
        [
          "landing-pages",
          "Landing page design"
        ],
        [
          "corporate-websites",
          "Corporate web design"
        ],
        [
          "website-redesign",
          "Website redesign"
        ],
        [
          "wordpress-care",
          "WordPress maintenance"
        ],
        [
          "wordpress-development",
          "WordPress development"
        ]
      ]
    ]
  ],
  "dev": [
    [
      "Bespoke development",
      [
        [
          "web-applications",
          "Web application development"
        ],
        [
          "api-integrations",
          "API integration services"
        ],
        [
          "website-speed-security",
          "Website speed & security"
        ]
      ]
    ],
    [
      "Business systems",
      [
        [
          "business-automation",
          "Business process automation"
        ],
        [
          "crm-development",
          "CRM development"
        ],
        [
          "business-dashboards",
          "Business intelligence dashboards"
        ],
        [
          "client-portals",
          "Client portal development"
        ],
        [
          "mobile-app-development",
          "Mobile app development"
        ]
      ]
    ],
    [
      "AI and payments",
      [
        [
          "ai-agents",
          "AI automation & agents"
        ],
        [
          "chatbot-development",
          "Chatbot development"
        ],
        [
          "payment-integration",
          "Payment gateway integration"
        ]
      ]
    ]
  ]
}
MRSEO_GB_PREMIUM_NAV
,true,512,JSON_THROW_ON_ERROR);}
function mrseo_en_gb_premium_sections($key){
 $out=array();foreach(mrseo_en_gb_premium_groups()[$key]??array() as $group){
 $items=array();foreach($group[1] as $item)$items[]=array('slug'=>$item[0],'label'=>$item[1],'url'=>mrseo_i18n_exact_url('en',$item[0]));
 $out[]=array('title'=>$group[0],'items'=>$items);}
 return $out;
}
function mrseo_en_gb_premium_catalog(){
 $names=array('seo'=>'SEO','ads'=>'Google Ads','commerce'=>'Ecommerce','sites'=>'Web Design','dev'=>'Web Development');
 $icons=array('seo'=>'<circle cx="10" cy="10" r="6.5"/><path d="m15 15 6 6"/>','ads'=>'<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>','commerce'=>'<path d="M4 8h16l1 13H3zM8 8V6a4 4 0 0 1 8 0v2"/>','sites'=>'<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.1M10 6.5h.1"/>','dev'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-15-5 18"/>');
 $parents=array('seo'=>'seo','ads'=>'google-ads','commerce'=>'online-shop-development','sites'=>'website-design','dev'=>'web-development');
 echo '<div class="mrseo-mega mrseo-mega--catalog" data-en-gb-mega="v4"><div class="mrseo-mega-grid mrseo-catalog-grid">';
 foreach($names as $key=>$label){echo '<section class="mrseo-catalog-group mrseo-catalog-group--'.esc_attr($key).'" data-catalog-group="'.esc_attr($key).'"><h3><a class="mrseo-catalog-parent" href="'.esc_url(mrseo_i18n_exact_url('en',$parents[$key])).'"><svg class="mrseo-catalog-icon" viewBox="0 0 24 24" width="27" height="27" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.$icons[$key].'</svg><span class="mrseo-catalog-title">'.esc_html($label).'</span><span class="mrseo-catalog-arrow" aria-hidden="true">↗</span></a></h3><div class="mrseo-catalog-links">';
 foreach(mrseo_en_gb_premium_sections($key) as $section){echo '<section class="mrseo-catalog-subgroup"><h3>'.esc_html($section['title']).'</h3>';foreach($section['items'] as $service)echo '<a class="mrseo-mega-item mrseo-catalog-link" href="'.esc_url($service['url']).'">'.esc_html($service['label']).'</a>';echo '</section>';}
 echo '</div></section>';}
 echo '</div><div class="mrseo-catalog-footer"><div><strong>Have a bespoke requirement?</strong><p>Tell us about it — we will discuss a practical solution.</p></div><a href="'.esc_url(mrseo_i18n_exact_url('en','contact')).'">Discuss your project ↗</a></div></div>';
}
add_action('wp_enqueue_scripts',static function(){
 if(mrseo_locale()!=='en')return;
 $uri=get_template_directory_uri();
 wp_enqueue_style('mrseo-en-gb-simple-menu',$uri.'/assets/ua-simple-menu.css',array('mrseo-services-menu-toggle'),'1.1.0');
 wp_enqueue_style('mrseo-en-gb-catalog-header',$uri.'/assets/ua-catalog-header.css',array('mrseo-en-gb-simple-menu'),'4.0.1');
},150);
