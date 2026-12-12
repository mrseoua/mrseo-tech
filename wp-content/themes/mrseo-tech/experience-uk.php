<?php
if(!defined('ABSPATH'))exit;
$pl=in_array(mrseo_locale(),array('pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true);
get_header();
?>
<style id="mrseo-experience-style">
.mx-experience{background:#f4efe7;color:#232321;overflow:hidden;font-family:inherit}
.mx-experience *{box-sizing:border-box}
.mx-experience .mx-wrap{width:min(1200px,calc(100% - 64px));margin-inline:auto}
.mx-experience .mx-kicker{font-size:13px;font-weight:800;letter-spacing:.12em;color:#a84432;text-transform:uppercase;display:block;margin-bottom:18px}
.mx-experience h1,.mx-experience h2,.mx-experience h3{color:#232321;letter-spacing:-.035em;margin:0;line-height:1.12}
.mx-experience h1{font-size:clamp(42px,5.3vw,79px);font-weight:800;max-width:760px}
.mx-experience h1 em{color:#a84432;font-style:normal}
.mx-experience h2{font-size:clamp(30px,3.8vw,53px);font-weight:800}
.mx-experience h3{font-size:23px;font-weight:750}
.mx-experience p{font-size:18px;line-height:1.65;color:#514c46;margin:18px 0 0;max-width:720px}
.mx-experience .mx-hero{min-height:570px;display:grid;grid-template-columns:1.15fr .85fr;align-items:center;gap:28px;padding-block:78px 66px}
.mx-hero .mx-intro{font-size:clamp(18px,1.5vw,22px);max-width:600px}
.mx-art{position:relative;isolation:isolate;border-radius:32px;background:radial-gradient(ellipse at 50% 48%,#fffaf1,#e4d9ca 83%);border:1px solid #d9cbbc;min-width:0;aspect-ratio:1/1;display:grid;place-items:center;overflow:hidden}
.mx-art svg{width:100%;height:100%;display:block}
.mx-art .mx-float{animation:mx-float 5s ease-in-out 1}
@keyframes mx-float{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
.mx-art-label{position:absolute;bottom:24px;left:24px;font-size:12px;font-weight:800;letter-spacing:.12em;color:#63574b}
.mx-policy{padding-block:66px;border-top:1px solid #d9cfc1;display:grid;grid-template-columns:.85fr 1.15fr;gap:56px;align-items:start}
.mx-policy h2{max-width:520px}
.mx-policy p:first-child{margin-top:0}
.mx-values{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;padding-bottom:70px}
.mx-value{padding:25px 20px;min-width:0;border:1px solid #dbd0c3;background:#fffaf3;border-radius:18px}
.mx-value svg{width:36px;height:36px;color:#a84432;margin-bottom:18px}
.mx-value h3{font-size:18px;letter-spacing:-.02em;overflow-wrap:anywhere}
.mx-skills{padding-block:66px;border-top:1px solid #d9cfc1}
.mx-skills-grid{margin-top:30px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.mx-skill{display:flex;justify-content:space-between;align-items:center;gap:16px;min-width:0;text-decoration:none!important;color:#232321!important;border:1px solid #d9cfc1;border-radius:15px;background:#fffaf3;padding:22px;font-size:20px;font-weight:750;transition:border-color .2s}
.mx-skill span{color:#a84432}
.mx-skill:hover,.mx-skill:focus-visible{border-color:#a84432}
.mx-cta{margin-bottom:64px;padding:36px;background:#e8dfd3;border:1px solid #d9cabb;border-radius:24px;display:flex;justify-content:space-between;gap:24px;align-items:center}
.mx-cta h2{font-size:clamp(26px,3vw,42px);max-width:720px}
.mx-button{display:inline-flex;align-items:center;justify-content:center;background:#a84432!important;color:#fff!important;text-decoration:none!important;font-size:16px;font-weight:750;padding:17px 24px;border-radius:10px;min-height:48px;text-align:center;flex-shrink:0}
.mx-experience a:focus-visible{outline:3px solid #232321;outline-offset:4px}
@media(max-width:900px){.mx-experience .mx-hero,.mx-policy{grid-template-columns:1fr;gap:26px;min-height:0}.mx-art{max-width:510px;width:100%;margin-inline:auto}.mx-values{grid-template-columns:repeat(2,minmax(0,1fr))}.mx-cta{align-items:flex-start;flex-direction:column}}
@media(max-width:520px){.mx-experience .mx-wrap{width:calc(100% - 36px)}.mx-experience .mx-hero{padding-block:45px 36px}.mx-experience h1{font-size:clamp(36px,9vw,46px)}.mx-experience p{font-size:17px}.mx-policy,.mx-skills{padding-block:36px}.mx-values{gap:10px;padding-bottom:36px}.mx-value{padding:18px 12px}.mx-value h3{font-size:16px}.mx-skills-grid{grid-template-columns:1fr}.mx-skill{font-size:18px;padding:18px}.mx-cta{padding:24px;margin-bottom:36px}.mx-button{width:100%}.mx-art-label{bottom:16px;left:16px;font-size:10px}}
@media(prefers-reduced-motion:reduce){.mx-art .mx-float{animation:none}.mx-skill{transition:none}}
</style>
<div class="mx-experience" data-experience="uk">
 <section class="mx-wrap mx-hero" aria-labelledby="mx-title">
  <div><span class="mx-kicker"><?php echo esc_html(mrseo_pl_editorial_text('НАШ ДОСВІД / MRSEO.TECH'));?></span><h1 id="mx-title"><?php echo esc_html(mrseo_pl_editorial_text('Ваш бізнес. Ваші дані.'));?> <em><?php echo esc_html(mrseo_pl_editorial_text('Наша відповідальність.'));?></em></h1><p class="mx-intro"><?php echo esc_html(mrseo_pl_editorial_text('Команда з 10-річним професійним досвідом у SEO, Google Ads, створенні сайтів та цифрових технологіях.'));?></p></div>
  <div class="mx-art" aria-hidden="true">
   <svg viewBox="0 0 480 480" xmlns="http://www.w3.org/2000/svg">
    <defs>
     <linearGradient id="mx-metal" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#fffaf1"/><stop offset=".4" stop-color="#c7b8a8"/><stop offset=".68" stop-color="#eee6da"/><stop offset="1" stop-color="#8c7969"/></linearGradient>
     <linearGradient id="mx-face" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#b95743"/><stop offset="1" stop-color="#783226"/></linearGradient>
     <linearGradient id="mx-base" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#eee6d9"/><stop offset="1" stop-color="#c6b39e"/></linearGradient>
     <radialGradient id="mx-shadow"><stop stop-color="#503827" stop-opacity=".27"/><stop offset="1" stop-color="#503827" stop-opacity="0"/></radialGradient>
    </defs>
    <circle cx="240" cy="226" r="169" fill="none" stroke="#b8a896" stroke-opacity=".5"/><circle cx="240" cy="226" r="198" fill="none" stroke="#b8a896" stroke-opacity=".26"/>
    <ellipse cx="240" cy="377" rx="169" ry="55" fill="url(#mx-shadow)"/>
    <path d="M86 337 244 291 397 340 245 395Z" fill="#faf4ea"/><path d="M86 337 245 395 245 425 86 366Z" fill="#d5c5b3"/><path d="M245 395 397 340 397 369 245 425Z" fill="url(#mx-base)"/>
    <g class="mx-float"><ellipse cx="244" cy="343" rx="103" ry="28" fill="url(#mx-shadow)"/>
    <path d="M168 199v-59a72 72 0 0 1 144 0v59" fill="none" stroke="#8f7b69" stroke-width="37" stroke-linecap="round" transform="translate(10,-4)"/>
    <path d="M168 199v-59a72 72 0 0 1 144 0v59" fill="none" stroke="url(#mx-metal)" stroke-width="31" stroke-linecap="round"/>
    <path d="M142 210 171 191 330 191 357 213 357 315 329 337 170 337 142 315Z" fill="#71382d"/>
    <rect x="132" y="209" width="211" height="139" rx="20" fill="url(#mx-face)"/>
    <rect x="145" y="222" width="185" height="113" rx="13" fill="none" stroke="#e6a18e" stroke-opacity=".6"/>
    <circle cx="238" cy="268" r="18" fill="#f1ddd0"/><path d="m231 278-4 26h22l-4-26" fill="#f1ddd0"/>
    <path d="M152 230h46" stroke="#f0a797" stroke-width="3" stroke-linecap="round" opacity=".7"/>
    </g>
   </svg><span class="mx-art-label">MRSEO / CONFIDENTIALITY</span>
  </div>
 </section>
 <section class="mx-wrap mx-policy" aria-labelledby="mx-policy-title"><div><span class="mx-kicker"><?php echo esc_html(mrseo_pl_editorial_text('ПРОФЕСІЙНА ЕТИКА'));?></span><h2 id="mx-policy-title"><?php echo esc_html(mrseo_pl_editorial_text('Довіра важливіша за публічність.'));?></h2></div><div><p><?php echo esc_html(mrseo_pl_editorial_text('Ми свідомо не публікуємо імена наших клієнтів, їхні фінансові показники, рекламні бюджети, стратегії просування та внутрішні бізнес-процеси.'));?></p><p><?php echo esc_html(mrseo_pl_editorial_text('Результати нашої роботи належать нашим клієнтам. Ми не використовуємо їхні комерційні дані для власної реклами.'));?></p></div></section>
 <div class="mx-wrap mx-values" aria-label="<?php echo esc_attr(mrseo_pl_editorial_text('Принципи роботи'));?>">
 <?php $values=array(mrseo_pl_editorial_text('Конфіденційність')=>'<path d="M12 2 3 6v6c0 5 4 8 9 10 5-2 9-5 9-10V6z"/><path d="m8 12 3 3 5-6"/>',mrseo_pl_editorial_text('Захист інформації')=>'<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/>',mrseo_pl_editorial_text('Професійна етика')=>'<path d="M4 12 8 5l4 2 4-2 4 7-7 7-3-1-6-6zM9 10l3-3m-1 8 3 3"/>',mrseo_pl_editorial_text('Відповідальність')=>'<path d="M6 3h9l4 4v14H6zM15 3v5h4m-9 6 2 2 4-5"/>');foreach($values as $label=>$svg):?>
 <div class="mx-value"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $svg;?></svg><h3><?php echo esc_html($label);?></h3></div>
 <?php endforeach;?>
 </div>
 <section class="mx-wrap mx-skills" aria-labelledby="mx-skills-title"><span class="mx-kicker"><?php echo esc_html(mrseo_pl_editorial_text('КОМПЕТЕНЦІЇ'));?></span><h2 id="mx-skills-title"><?php echo esc_html(mrseo_pl_editorial_text('Досвід, який працює на ваш бізнес.'));?></h2><p><?php echo esc_html(mrseo_pl_editorial_text('Працюємо з інтернет-магазинами, локальним бізнесом та компаніями, яким потрібні цифрові рішення.'));?></p><div class="mx-skills-grid"><?php foreach(array('seo'=>mrseo_pl_editorial_text('SEO-просування'),'google-ads'=>'Google Ads','horoshop'=>mrseo_pl_editorial_text('Інтернет-магазини на Хорошоп'),'service-websites'=>mrseo_pl_editorial_text('Створення сайтів'),'web-development'=>mrseo_pl_editorial_text('Веброзробка та автоматизація')) as $slug=>$label):?><a class="mx-skill" href="<?php echo esc_url(mrseo_url($pl?(array('horoshop'=>'tworzenie-sklepow-internetowych','service-websites'=>'tworzenie-stron-internetowych')[$slug]??$slug):$slug,$pl?mrseo_locale():'uk'));?>"><?php echo esc_html($label);?><span aria-hidden="true">↗</span></a><?php endforeach;?></div></section>
 <section class="mx-wrap mx-cta"><h2><?php echo esc_html(mrseo_pl_editorial_text('Зосереджені на вашому бізнесі, а не на власній публічності.'));?></h2><a class="mx-button" href="<?php echo esc_url(in_array(mrseo_locale(),array('fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true)?mrseo_url('contact',mrseo_locale()):($pl?mrseo_url('contact','pl'):mrseo_url('contact','uk')));?>"><?php echo esc_html(mrseo_pl_editorial_text('Обговорити співпрацю ↗'));?></a></section>
</div>
<?php get_footer();?>
