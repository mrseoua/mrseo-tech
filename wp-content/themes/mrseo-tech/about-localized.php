<?php
if(!defined('ABSPATH'))exit;
if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))require_once get_template_directory().'/inc/ua-final-interior-visuals.php';
if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true)){require_once get_template_directory().'/inc/premium-ua-editorial.php';mrseo_pue_setup('about');}
if(mrseo_locale()==='ru'){require_once get_template_directory().'/inc/premium-ru-editorial.php';mrseo_rue_setup('about');}
if(mrseo_locale()==='en'){require_once get_template_directory().'/inc/premium-en-gb-editorial.php';mrseo_gbe_setup('about');}
get_header();if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_marker('about');elseif(mrseo_locale()==='ru')mrseo_rue_marker('about');elseif(mrseo_locale()==='en')mrseo_gbe_marker('about');
?>
<div class="about-page">
  <section class="about-hero" aria-labelledby="about-heading">
    <div class="container about-hero-grid">
      <div class="about-hero-copy">
        <nav class="breadcrumbs" aria-label="<?php echo esc_attr(mrseo_pl_editorial_locale('Навігація','Навигация','Breadcrumb'));?>">
          <a href="<?php echo esc_url(mrseo_url());?>"><?php echo esc_html(mrseo_pl_editorial_locale('Головна','Главная','Home'));?></a>
          <span>/</span>
          <span><?php echo esc_html(mrseo_pl_editorial_locale('Про нас','О нас','About'));?></span>
        </nav>
        <div class="eyebrow"><?php echo esc_html(mrseo_pl_editorial_locale('ЗНАЙОМСТВО З MRSEO.TECH','ЗНАКОМСТВО С MRSEO.TECH','MEET MRSEO.TECH'));?></div>
        <h1 id="about-heading"><?php echo esc_html(mrseo_pl_editorial_locale(
          'Невелика команда. Великі задачі — зрозумілі рішення.',
          'Небольшая команда. Большие задачи — понятные решения.',
          'A small team. Big challenges. Clear solutions.'
        ));?></h1>
        <p class="about-hero-lead"><?php echo esc_html(mrseo_pl_editorial_locale(
          'Ми — невелика команда професіоналів із 10-річним досвідом у SEO, Google Ads, аналітиці та створенні сайтів. Як агентство інтернет-маркетингу, поєднуємо ці напрями, щоб знаходити причини проблем бізнесу й вирішувати їх без зайвої складності.',
          'Мы — небольшая команда профессионалов с 10-летним опытом в SEO, Google Ads, аналитике и создании сайтов. Помогаем бизнесу находить причины проблем и решать их без лишней сложности.',
          (mrseo_locale()==='en'?'We are a small team with 10 years of experience in SEO, Google Ads, analytics and web development. We find why businesses struggle to attract customers, make sales or manage their online operations, then put practical improvements in place.':'We are a small team of professionals with 10 years of experience in SEO, Google Ads, analytics and website development. We help businesses understand what is not working and fix it without unnecessary complexity.')
        ));?></p>
        <a class="btn about-hero-action" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html(mrseo_pl_editorial_locale('Обговорити вашу задачу','Обсудить вашу задачу','Discuss your challenge'));?> <span aria-hidden="true">↗</span></a>
      </div>
      <div class="about-experience" aria-label="<?php echo esc_attr(mrseo_pl_editorial_locale('10 років практичного досвіду','10 лет практического опыта','10 years of practical experience'));?>">
        <div class="about-experience-top"><span>MRSEO.TECH</span><span>↗</span></div>
        <div class="about-experience-main">
          <span class="about-experience-number">10</span>
          <span class="about-experience-caption"><?php echo esc_html(mrseo_pl_editorial_locale('років практичного досвіду','лет практического опыта','years of hands-on experience'));?></span>
        </div>
        <div class="about-experience-bottom">
          <span><?php echo esc_html(mrseo_pl_editorial_locale('НЕВЕЛИКА КОМАНДА','НЕБОЛЬШАЯ КОМАНДА','SMALL TEAM'));?></span>
          <div><span>SEO</span><span><?php echo esc_html(mrseo_pl_editorial_locale('РЕКЛАМА','ADS','ADS'));?></span><span><?php echo esc_html(mrseo_pl_editorial_locale('ДАНІ','DATA','DATA'));?></span><span><?php echo esc_html(mrseo_pl_editorial_locale('САЙТИ','WEB','WEB'));?></span></div>
        </div>
         <?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_art('about-experience','pue-about-hero');elseif(mrseo_locale()==='ru')mrseo_rue_art('about-experience','pue-about-hero');elseif(mrseo_locale()==='en')mrseo_gbe_art('about-experience','pue-about-hero');?>
        <span class="about-experience-ring about-experience-ring-one" aria-hidden="true"></span>
        <span class="about-experience-ring about-experience-ring-two" aria-hidden="true"></span>
      </div>
    </div>
  </section>
  <section class="about-method" aria-labelledby="about-method-heading">
    <div class="container">
      <div class="about-section-intro">
        <div class="eyebrow"><?php echo esc_html(mrseo_pl_editorial_locale('ЯК МИ ПРАЦЮЄМО','КАК МЫ РАБОТАЕМ','HOW WE WORK'));?></div>
        <h2 id="about-method-heading"><?php echo esc_html(mrseo_pl_editorial_locale('Спочатку розуміємо проблему. Потім діємо.','Сначала понимаем проблему. Потом действуем.','Understand the problem first. Then act.'));?></h2>
      </div>
      <?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_pause();elseif(mrseo_locale()==='ru')mrseo_rue_pause();elseif(mrseo_locale()==='en')mrseo_gbe_pause();?>
      <div class="about-method-grid">
        <?php
        $steps=array(
          array('01',mrseo_pl_editorial_locale('Слухаємо','Слушаем','We listen'),mrseo_pl_editorial_locale(
            'З’ясовуємо, що турбує бізнес: мало звернень, дорогі продажі чи сайт, який не знаходять у Google.',
            'Выясняем, что беспокоит бизнес: мало заявок, дорогие продажи или сайт, который не находят в Google.',
            (mrseo_locale()==='en'?'We start with what matters to you: too few enquiries, high customer acquisition costs or a website customers cannot find.':'We start with the real issue: too few enquiries, expensive sales or a website that customers cannot find.')
          )),
          array('02',mrseo_pl_editorial_locale('Перевіряємо','Проверяем','We investigate'),mrseo_pl_editorial_locale(
            'Дивимося на сайт, рекламу та дані. Шукаємо причини, а не припускаємо, що потрібно все переробляти.',
            'Смотрим сайт, рекламу и данные. Ищем причины, а не предполагаем, что нужно переделать всё.',
            'We examine the site, campaigns and data to find causes rather than assume everything needs replacing.'
          )),
          array('03',mrseo_pl_editorial_locale('Вирішуємо','Решаем','We solve'),mrseo_pl_editorial_locale(
            'Пропонуємо зрозумілий план, впроваджуємо погоджені зміни й перевіряємо, що вони дали бізнесу.',
            'Предлагаем понятный план, внедряем согласованные изменения и проверяем, что они дали бизнесу.',
            'We agree on a clear plan, make the chosen improvements and check what they changed for the business.'
          ))
        );
        foreach($steps as $step):?>
        <article class="about-method-item">
          <span class="about-method-index"><?php echo esc_html($step[0]);?></span><?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_art(array('01'=>'about-listen','02'=>'about-investigate','03'=>'about-solve')[$step[0]]);elseif(mrseo_locale()==='ru')mrseo_rue_art(array('01'=>'about-listen','02'=>'about-investigate','03'=>'about-solve')[$step[0]]);elseif(mrseo_locale()==='en')mrseo_gbe_art(array('01'=>'about-listen','02'=>'about-investigate','03'=>'about-solve')[$step[0]]);?>
          <h3><?php echo esc_html($step[1]);?></h3>
          <p><?php echo esc_html($step[2]);?></p>
        </article>
        <?php endforeach;?>
      </div>
    </div>
  </section>
  <?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_render_ua_about_visual();elseif(mrseo_locale()==='ru')mrseo_render_ru_about_visual();elseif(mrseo_locale()==='en')mrseo_render_en_gb_about_visual(); ?>
  <section class="about-fit" aria-labelledby="about-fit-heading">
    <div class="container">
      <div class="about-section-intro about-fit-heading">
        <div class="eyebrow"><?php echo esc_html(mrseo_pl_editorial_locale('З ЧИМ ДО НАС ЗВЕРТАЮТЬСЯ','С ЧЕМ К НАМ ОБРАЩАЮТСЯ','WHAT WE HELP WITH'));?></div>
        <h2 id="about-fit-heading"><?php echo esc_html(mrseo_pl_editorial_locale('У кожного бізнесу — своя задача.','У каждого бизнеса — своя задача.','Every business has a different challenge.'));?></h2>
      </div>
      <div class="about-fit-grid">
        <?php
        $audiences=array(
          array('ecommerce-seo',mrseo_pl_editorial_locale('Інтернет-магазинам','Интернет-магазинам','Online stores'),mrseo_pl_editorial_locale('Коли товарів багато, а покупців із пошуку замало.','Когда товаров много, а покупателей из поиска мало.','When a large catalogue brings too few search-driven buyers.')),
          array('service-websites',mrseo_pl_editorial_locale('Бізнесу послуг','Бизнесу услуг','Service businesses'),mrseo_pl_editorial_locale('Коли сайт є, але звернення приходять рідко.','Когда сайт есть, но обращений мало.','When the website exists but enquiries are scarce.')),
          array('google-ads',mrseo_pl_editorial_locale('Тим, хто рекламується','Тем, кто запускает рекламу','Advertisers'),mrseo_pl_editorial_locale('Коли бюджет витрачається, а результат незрозумілий.','Когда бюджет расходуется, а результат непонятен.','When the ad budget is spent but results are unclear.'))
        );
        foreach($audiences as $i=>$audience):?>
        <a class="about-fit-card" href="<?php echo esc_url(mrseo_url($audience[0]));?>">
          <span class="about-fit-top"><span><?php echo esc_html(sprintf('%02d',$i+1));?></span><span aria-hidden="true">↗</span></span>
          <?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_art(array('about-fit-store','about-fit-service','about-fit-ads')[$i]);elseif(mrseo_locale()==='ru')mrseo_rue_art(array('about-fit-store','about-fit-service','about-fit-ads')[$i]);elseif(mrseo_locale()==='en')mrseo_gbe_art(array('about-fit-store','about-fit-service','about-fit-ads')[$i]);?><h3><?php echo esc_html($audience[1]);?></h3>
          <p><?php echo esc_html($audience[2]);?></p>
        </a>
        <?php endforeach;?>
      </div>
    </div>
  </section>
  <section class="about-final">
    <div class="container about-final-inner">
      <div><?php if(in_array(mrseo_locale(),array('uk','pl','de','fr','it','es','nl','sv','da','fi','cs','pt','ro','el','hu','sk','hr','bg','md','md-ru'),true))mrseo_pue_art('about-next','pue-about-next');elseif(mrseo_locale()==='ru')mrseo_rue_art('about-next','pue-about-next');elseif(mrseo_locale()==='en')mrseo_gbe_art('about-next','pue-about-next');?>
        <div class="eyebrow"><?php echo esc_html(mrseo_pl_editorial_locale('ПОЧНІМО З ГОЛОВНОГО','НАЧНЁМ С ГЛАВНОГО','START WITH WHAT MATTERS'));?></div>
        <h2><?php echo esc_html(mrseo_pl_editorial_locale('Розкажіть, що не працює. Знайдемо, з чого почати.','Расскажите, что не работает. Найдём, с чего начать.','Tell us what is not working. We will find where to start.'));?></h2>
      </div>
      <a class="about-final-link" href="<?php echo esc_url(mrseo_url('contact'));?>"><?php echo esc_html(mrseo_pl_editorial_locale('Обговорити проєкт','Обсудить проект','Discuss your project'));?> <span aria-hidden="true">↗</span></a>
    </div>
  </section>
</div>
<?php get_footer();?>
