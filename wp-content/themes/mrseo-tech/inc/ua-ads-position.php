<?php
if(!defined('ABSPATH'))exit;
/** Ukrainian Ads positioning: one renderer, seven service-specific messages. */
function mrseo_ads_position_copy($slug){
 if(mrseo_native_market())return mrseo_native_ads_position($slug);
 if(mrseo_locale()==='pl'){
  $copy=mrseo_pl_ads_position($slug);
  if($copy)return $copy;
  return json_decode(<<<'MRSEO_PL_ADS_POSITION'
{"google-ads-audit":{"hero":"Nie sprzedajemy drogiego audytu dla samego raportu PDF.","headline":["Nie kolejna prezentacja.","Konkretna odpowiedź, gdzie trafia budżet."],"items":[["Nie wymyślamy problemów, żeby sprzedać stałą obsługę.","Sprawdzamy koszty, konfigurację kampanii i wiarygodność konwersji."],["Nie zostawiamy Cię z wykresami bez wyjaśnienia.","Otrzymujesz wnioski i priorytety poprawek. Wdrożenie uzgadniamy oddzielnie."]],"close":"Jednorazowy audyt bez obowiązku zamawiania stałej obsługi."},"merchant-center":{"hero":"Nie sprzedajemy zbędnych zmian ani gwarancji odblokowania.","headline":["Nie płać za przypadkowe zmiany.","Najpierw ustalmy przyczynę odrzucenia."],"items":[["Nie naliczamy opłat za niepotrzebną przebudowę katalogu.","Sprawdzamy komunikaty Google, dane produktów, ceny, dostępność i zgodność strony."],["Nie gwarantujemy odblokowania konta.","Wyjaśniamy, co można poprawić, co zależy od Google i jaki zakres prac uzgadniamy."]],"close":"Osobną diagnostykę można zamówić bez obsługi kampanii reklamowych."}}
MRSEO_PL_ADS_POSITION
,true,512,JSON_THROW_ON_ERROR)[$slug]??null;
 }
 static $copy=null;
 if($copy===null)$copy=json_decode(<<<'MRSEO_ADS_POSITION'
{"google-ads":{"hero":"Не роздуваємо бюджети. Не продаємо красиві звіти.","headline":["Ваш бюджет має працювати.","Не на агенцію — на ваш бізнес."],"items":[["Не виставляємо рахунки на тисячі доларів лише тому, що можемо.","Вартість ведення визначає обсяг робіт. Рекламні витрати Google та оплату наших послуг обговорюємо окремо."],["Кліки та графіки — ще не прибуток.","Оцінюємо заявки, покупки й витрати. Якщо даних недостатньо, прямо про це говоримо."],["Не продаємо рекламу, якої ви не потребуєте.","Пропонуємо кампанії під ваші завдання, а зміни бюджету погоджуємо з вами."]],"close":"Ми зацікавлені не в тому, щоб ви більше витрачали, а в тому, щоб реклама допомагала вам більше заробляти."},"google-search-ads":{"hero":"Не продаємо кліки заради кліків.","headline":["Вам потрібні клієнти.","А не лічильник переходів."],"items":[["Не роздуваємо бюджет заради більшої кількості кліків.","Перевіряємо пошукові фрази, зайві витрати та вартість цільових звернень."],["Не прикриваємося високим CTR.","Показуємо, які запити та оголошення приводять заявки, якщо їхній облік налаштовано."]],"close":"Вартість робіт погоджуємо до старту."},"performance-max":{"hero":"Не маскуємо збитки красивим ROAS.","headline":["Оборот — ще не прибуток.","Реклама має сенс, коли сходиться економіка."],"items":[["Не збільшуємо бюджет лише тому, що Google це рекомендує.","Враховуємо маржу, вартість замовлення та достовірність обліку покупок, якщо ці дані доступні."],["Не продаємо ілюзію успішної автоматизації.","Перевіряємо фід, конверсії та зміни кампаній, щоб відрізняти обґрунтовані рішення від випадкових коливань."]],"close":"Погоджуємо витрати й критерії оцінки до змін."},"google-shopping":{"hero":"Не змушуємо платити за покази будь-якою ціною.","headline":["Більше показів — не мета.","Важливо, які товари продаються."],"items":[["Не рекламуємо весь каталог без розбору.","Враховуємо попит, витрати, наявність і доступні дані про маржу товарів."],["Не виправдовуємо зайві витрати красивими звітами.","Показуємо, де реклама витрачає гроші та які товари приносять замовлення за доступними даними."]],"close":"Роботи й рекламний бюджет погоджуємо окремо."},"local-google-ads":{"hero":"Не витрачаємо ваш бюджет на непотрібну географію.","headline":["Ваші гроші — на ваших клієнтів.","Не на покази за межами зони роботи."],"items":[["Не нав’язуємо масштабні кампанії місцевому бізнесу.","Підбираємо географію під реальну зону обслуговування та погоджуємо бюджет."],["Не видаємо кожен клік за клієнта.","Перевіряємо пошукові запити, дзвінки й заявки, якщо їх можна коректно відстежити."]],"close":"Платите за погоджені роботи, а не за масштаб заради масштабу."},"google-ads-audit":{"hero":"Не продаємо дорогий аудит заради PDF-звіту.","headline":["Не ще одна презентація.","Конкретна відповідь, куди йдуть гроші."],"items":[["Не вигадуємо проблеми, щоб продати подальше ведення.","Перевіряємо витрати, налаштування кампаній і достовірність обліку конверсій."],["Не залишаємо вас із графіками без пояснень.","Ви отримуєте обґрунтовані висновки та пріоритети виправлень. Впровадження погоджуємо окремо."]],"close":"Разовий аудит без зобов’язання замовляти регулярне ведення."},"merchant-center":{"hero":"Не продаємо зайвих налаштувань і гарантій розблокування.","headline":["Не платіть за хаотичні правки.","Спочатку знайдемо причину відхилення."],"items":[["Не виставляємо рахунок за непотрібну переробку каталогу.","Перевіряємо повідомлення Google, товарні дані, ціни, наявність і відповідність сайту."],["Не обіцяємо гарантованого розблокування.","Пояснюємо, що можна виправити, які дії залежать від Google та що входить у погоджену роботу."]],"close":"Окрему перевірку можна замовити без ведення рекламних кампаній."}}
MRSEO_ADS_POSITION
,true,512,JSON_THROW_ON_ERROR);
 return $copy[$slug]??null;
}
function mrseo_ads_position_hero($slug){
 $copy=mrseo_ads_position_copy($slug);
 if(!$copy)return;
 ?>
 <a class="mrseo-ads-position-link" href="#mrseo-ads-approach"><?php echo esc_html($copy['hero']);?> <span aria-hidden="true">↓</span></a>
 <?php
}
function mrseo_ads_position_render($slug){
 $copy=mrseo_ads_position_copy($slug);
 if(!$copy)return;
 $hub=$slug==='google-ads';
 ?>
 <section data-ua-stage="approach" class="mrseo-ads-position<?php echo $hub?' mrseo-ads-position-hub':'';?>" id="mrseo-ads-approach" aria-labelledby="mrseo-ads-position-title">
  <div class="pti-wrap mrseo-ads-position-wrap">
   <div class="mrseo-ads-position-intro">
    <span class="mrseo-ads-position-kicker"><?php echo mrseo_native_market()?mrseo_native_local('03 / UNSER ANSATZ','03 / NOTRE APPROCHE','03 / IL NOSTRO APPROCCIO','03 / CÓMO TRABAJAMOS','03 / ONZE AANPAK','03 / SÅ ARBETAR VI','03 / SÅDAN ARBEJDER VI','03 / NÄIN TYÖSKENTELEMME'):(mrseo_locale()==='pl'?'03 / PRACUJEMY INACZEJ':'03 / МИ ПРАЦЮЄМО ІНАКШЕ');?></span>
    <h2 id="mrseo-ads-position-title"><?php echo esc_html($copy['headline'][0]);?> <em><?php echo esc_html($copy['headline'][1]);?></em></h2>
   </div>
   <div class="mrseo-ads-position-items">
    <?php foreach($copy['items'] as $item):?>
    <div class="mrseo-ads-position-item"><h3><?php echo esc_html($item[0]);?></h3><p><?php echo esc_html($item[1]);?></p></div>
    <?php endforeach;?>
   </div>
   <p class="mrseo-ads-position-close"><?php echo esc_html($copy['close']);?></p>
  </div>
 </section>
 <?php
}
