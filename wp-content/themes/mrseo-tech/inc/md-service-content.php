<?php
if (!defined('ABSPATH')) exit;

/** Commercial landing pages validated for each language of the Moldovan market. */
function mrseo_md_services(string $market): array {
    static $pages;
    if ($pages === null) {
        $pages = [
            'md' => [
                'website-design' => mrseo_md_offer(
                    'Creare site-uri în Moldova',
                    'Un site care aduce cereri de ofertă.',
                    'Construim site-uri pentru firme din Republica Moldova, cu pagini de servicii, versiuni lingvistice la nevoie și formulare testate pe telefon.',
                    'SITUAȚIE · OFERTĂ · LANSARE',
                    'Clienții cer aceleași detalii de fiecare dată?',
                    'Un vizitator trebuie să poată afla ce oferi, unde lucrezi și cum poate cere o ofertă, chiar de pe telefon.',
                    [
                        ['Oferta e împrăștiată', 'Serviciile apar doar în postări sau PDF-uri.', 'Grupăm oferta în pagini ușor de găsit și stabilim ce trebuie să știe clientul înainte să sune.'],
                        ['Două limbi, două versiuni', 'Unele pagini în rusă și română conțin date diferite.', 'Stabilim ce traduci, legăm echivalentele și testăm trecerea dintre limbi.'],
                        ['Cererea se pierde pe mobil', 'Formularul se încarcă greu sau ajunge la adresa greșită.', 'Trimitem cereri de probă și verificăm traseul până la căsuța de e-mail.'],
                    ],
                    [
                        ['Se poate modifica site-ul după lansare?', 'Da. Stabilim din brief cine actualizează textele și alegem un sistem potrivit echipei. Predăm accesul și instrucțiunile.'],
                        ['Trebuie să public în ambele limbi?', 'Alegem limbile după publicul tău și capacitatea de a menține textele actuale. Fiecare pagină tradusă are o adresă proprie.'],
                        ['Cum primesc un deviz?', 'Trimite lista serviciilor, materialele disponibile și exemplele care îți plac. Devizul precizează paginile, funcțiile și testele incluse.'],
                    ],
                    ['Pagini și formular gata de predare', 'Primești site-ul, accesul și lista verificărilor pentru formular, navigare și paginile publicate.'],
                    'Discută despre site', ['seo', 'online-shop-development', 'google-ads']
                ),
                'online-shop-development' => mrseo_md_offer(
                    'Creare magazine online în Moldova',
                    'De la produs la comandă verificată.',
                    'Construim magazine online pentru vânzători din Republica Moldova. Configurăm catalogul, prețurile în MDL și metodele de plată și livrare confirmate.',
                    'CATALOG · PLATĂ · LIVRARE',
                    'Poți prelua o comandă fără intervenție manuală?',
                    'Un magazin funcțional transmite clar cât costă produsul, cum ajunge la client și ce se întâmplă după confirmare.',
                    [
                        ['Catalog greu de ținut la zi', 'Prețul sau stocul diferă între fișier și produs.', 'Pregătim câmpurile pentru stoc, preț în MDL și variantele de produs, apoi testăm un import.'],
                        ['Livrare neclară', 'Cumpărătorul nu știe când i se aplică un cost diferit.', 'Verificăm zonele, regulile de livrare și totalul afișat înainte de comandă.'],
                        ['Plată fără confirmare', 'Echipa nu știe ce comenzi trebuie procesate.', 'Testăm plata și stările comenzii folosind metoda și furnizorul confirmați de comerciant.'],
                    ],
                    [
                        ['Puteți activa orice furnizor de plăți?', 'Verificăm documentația, moneda, contractul comerciantului și accesul de test înainte de a confirma integrarea.'],
                        ['Cum alegem platforma?', 'Comparam catalogul, importurile, costurile și opțiunile de plată și livrare. Alegerea este parte din specificație.'],
                        ['Pot păstra catalogul actual?', 'Verificăm sursa produselor și facem un import de probă, inclusiv variante, prețuri și reguli pentru stoc.'],
                    ],
                    ['Comandă de probă și flux documentat', 'Primești un test de comandă, lista metodelor activate și instrucțiuni pentru operarea catalogului.'],
                    'Discută despre magazin', ['website-design', 'seo', 'google-ads']
                ),
                'seo' => mrseo_md_offer(
                    'Servicii SEO în Moldova',
                    'Adu oferta în căutările relevante.',
                    'Verificăm căutările din Republica Moldova, paginile care se afișează și traseul către cerere. Stabilim prioritățile SEO pe baza datelor disponibile.',
                    'CERERE · PAGINI · MĂSURARE',
                    'Apare pagina corectă atunci când ești căutat?',
                    'O firmă poate primi vizite pe pagina principală, în timp ce ofertele pentru care clienții caută informații rămân ascunse.',
                    [
                        ['Pagina greșită în rezultate', 'Prima pagină apare la căutări care au nevoie de o ofertă precisă.', 'Grupăm interogările din Moldova și atribuim fiecărui grup o pagină utilă.'],
                        ['Versiuni lingvistice amestecate', 'În Google apare o ofertă în altă limbă decât cea aleasă de client.', 'Verificăm canonical, hreflang și legăturile dintre paginile echivalente.'],
                        ['Vizite fără cereri', 'Serviciile locale apar la căutări, dar zona deservită este neclară.', 'Clarificăm aria serviciului și verificăm formularul. Analizăm profilul firmei dacă există și este eligibil.'],
                    ],
                    [
                        ['Este nevoie de pagini separate pentru fiecare oraș?', 'Doar dacă există o nevoie distinctă și ai informații utile despre serviciul prestat acolo. În rest, prezentăm zona reală pe pagina principală a serviciului.'],
                        ['Când pot evalua schimbările?', 'Stabilim un reper înainte de implementare și verificăm ulterior afișările, paginile accesate și cererile măsurabile. Ritmul depinde de site și de date.'],
                        ['Poate fi auditat un site bilingv?', 'Da. Verificăm separat căutările și paginile în fiecare limbă, apoi comparăm echivalentele și traseele către contact.'],
                    ],
                    ['Plan SEO pe pagini', 'Primești o listă ordonată de adrese și probleme, schimbările propuse și indicatorii de verificat după implementare.'],
                    'Discută despre SEO', ['website-design', 'online-shop-development', 'google-ads']
                ),
                'google-ads' => mrseo_md_offer(
                    'Servicii Google Ads în Moldova',
                    'Verifică ce aduc campaniile.',
                    'Pregătim și administrăm campanii Google Ads pentru firme din Republica Moldova. Verificăm termenii, zonele deservite și conversiile înainte de extindere.',
                    'CAMPANII · BUGET · CONVERSII',
                    'Bugetul produce cereri din zonele pe care le deservești?',
                    'Începem cu o campanie de căutare și cu acțiuni pe care echipa le poate verifica după trimitere.',
                    [
                        ['Clicuri din afara zonei', 'Anunțul trimite trafic care nu poate fi deservit.', 'Aliniem setările de locație cu zonele în care firma poate presta sau livra.'],
                        ['Se numără apăsările', 'Un clic pe buton arată ca o cerere primită.', 'Testăm formularul și evidența conversiei până la confirmarea unei cereri.'],
                        ['Limba nu corespunde ofertei', 'Anunțul în rusă deschide o pagină doar în română.', 'Grupăm mesajele și destinațiile după limbile pe care firma le poate susține.'],
                    ],
                    [
                        ['Unde se plătește bugetul?', 'Bugetul publicitar se plătește din contul Google Ads al firmei. Administrarea este o linie separată în ofertă.'],
                        ['Puteți prelua un cont existent?', 'Da, începem cu accesul acordat de titular și verificăm setările, istoricul și calitatea măsurării.'],
                        ['Sunt incluse Shopping și Performance Max?', 'Confirmăm separat cerințele contului, pieței și catalogului. Pornim de la formatul potrivit ofertei și datelor disponibile.'],
                    ],
                    ['Campanii și măsurare verificabile', 'Primești setările agreate, rezultatul testului de conversie și reguli clare pentru ajustarea bugetului.'],
                    'Discută despre Google Ads', ['website-design', 'online-shop-development', 'seo']
                ),
            ],
            'md-ru' => [
                'website-design' => mrseo_md_offer(
                    'Создание сайтов в Молдове',
                    'Покажите услуги и примите заявку.',
                    'Разрабатываем сайты для компаний в Молдове. Собираем понятные страницы услуг, настраиваем нужные языки и проверяем заявки с телефона.',
                    'ПРЕДЛОЖЕНИЕ · СТРАНИЦЫ · ЗАПУСК',
                    'Посетитель может выбрать услугу без звонка?',
                    'На сайте должно быть понятно, чем занимается фирма, кого она обслуживает и как с ней связаться.',
                    [
                        ['Услуги живут в соцсетях', 'Поиск приводит на разрозненные посты и устаревшие прайсы.', 'Собираем понятные страницы услуг из материалов компании.'],
                        ['Версии расходятся', 'Условия на русском и румынском сайте различаются.', 'Согласуем структуру двух языков и проверяем переходы между соответствующими страницами.'],
                        ['Заявки не доходят', 'На телефоне форму заполняют, а менеджер ничего не получает.', 'Отправляем тестовую заявку в согласованный ящик и проверяем сообщение для посетителя.'],
                    ],
                    [
                        ['Можно заказать сайт с двумя языками?', 'Да. Определим, для каких страниц нужны обе версии и кто будет обновлять каждую.'],
                        ['Смогу ли я менять текст?', 'Согласуем, что команда редактирует сама, и покажем, как обновлять такие страницы после передачи.'],
                        ['От чего зависит стоимость?', 'От количества страниц, языков, готовности материалов и интеграций. Смета фиксирует согласованный объём работ.'],
                    ],
                    ['Сайт и план передачи', 'Вы получаете доступы, краткую инструкцию и список проверок навигации и форм.'],
                    'Обсудить создание сайта', ['seo', 'online-shop-development']
                ),
                'online-shop-development' => mrseo_md_offer(
                    'Создание интернет-магазинов в Молдове',
                    'Проверьте путь от товара до заказа.',
                    'Разрабатываем магазины для продавцов в Молдове. Проектируем каталог, цены в MDL и оформление заказа с согласованной оплатой и доставкой.',
                    'КАТАЛОГ · ДОСТАВКА · ЗАКАЗ',
                    'Покупатель видит условия до оплаты?',
                    'Разберём, что нужно покупателю и менеджеру на каждом шаге заказа, начиная с карточки товара.',
                    [
                        ['Товар трудно выбрать', 'Похожие позиции отличаются ценой и вариантом, но это плохо видно.', 'Настраиваем категории, фильтры и варианты и проверяем несколько типовых товаров.'],
                        ['Стоимость доставки появляется поздно', 'Клиент узнаёт доплату после оформления.', 'Показываем условия и итоговую сумму до подтверждения заказа.'],
                        ['Статус заказа неизвестен', 'Менеджер проверяет почту и платёж вручную.', 'Настраиваем подтверждения для клиента и команды и проводим тестовый заказ.'],
                    ],
                    [
                        ['Можно оставить текущий каталог?', 'Проверим экспорт и сделаем пробный импорт, прежде чем переносить все товары.'],
                        ['Как выбрать оплату?', 'Проверим доступные магазину методы, валюту и требования провайдера. Подключение включается в смету после согласования.'],
                        ['Может ли магазин работать на двух языках?', 'Да. Согласуем перевод карточек, условий доставки и сообщений, а также единый учёт товаров.'],
                    ],
                    ['Тестовый заказ и инструкции', 'Передаём магазин после проверки каталога, доставки, подтверждений и согласованных способов оплаты.'],
                    'Обсудить интернет-магазин', ['website-design', 'seo']
                ),
                'seo' => mrseo_md_offer(
                    'SEO-продвижение сайтов в Молдове',
                    'Свяжите поиск с нужной услугой.',
                    'Проверяем поиск в Молдове и страницы, на которые он приводит. Составляем приоритеты SEO для компании с учётом языков и зоны обслуживания.',
                    'СПРОС · СТРАНИЦЫ · ЗАЯВКИ',
                    'Из поиска приходят люди, которым нужна другая услуга?',
                    'Для каждой востребованной услуги определяем страницу и проверяем, помогает ли она клиенту связаться с компанией.',
                    [
                        ['Одно предложение на нескольких страницах', 'Поиску сложно выбрать страницу для запроса.', 'Сопоставляем запросы с адресами и определяем, какие материалы объединить или уточнить.'],
                        ['Клиент видит другой язык', 'Переключатель и ссылки ведут на разные версии.', 'Проверяем эквиваленты, канонические адреса и переходы между языками.'],
                        ['Район обслуживания не указан', 'Обращения приходят из мест, куда фирма не выезжает.', 'Уточняем реальные зоны и проверяем, что это понятно из страницы и формы.'],
                    ],
                    [
                        ['Потребуется ли менять весь сайт?', 'По итогам проверки укажем конкретные страницы и начнём с правок, которые укладываются в согласованный объём.'],
                        ['Работаете с русскими и румынскими запросами?', 'Да. Сравниваем запросы и страницы по языкам отдельно, чтобы каждой аудитории было понятно предложение.'],
                        ['Как оценивать результат?', 'Согласуем исходные показатели и проверяем видимость страниц, переходы и измеряемые обращения. Сроки зависят от сайта и данных.'],
                    ],
                    ['Список приоритетов с адресами', 'Вы получаете перечень проверенных страниц, предлагаемые изменения и способ проверить их после внедрения.'],
                    'Обсудить продвижение', ['website-design', 'online-shop-development']
                ),
            ],
        ];
    }
    return $pages[$market] ?? [];
}

function mrseo_md_offer(string $title, string $heading, string $description, string $kicker,
    string $intro, string $introText, array $problems, array $faq, array $outcome,
    string $cta, array $related): array {
    $process = array_map(static fn($row) => [$row[0], $row[2]], $problems);
    return [
        'title' => $title . ' | MrSeo.tech',
        'description' => $description,
        'hero' => [$title . '.', $heading],
        'lead' => $description,
        'kicker' => $kicker,
        'intro' => $intro,
        'introText' => $introText,
        'problems' => $problems,
        'process' => $process,
        'outcomes' => [$outcome, $process[1], $process[2]],
        'example' => [$intro, $introText, $outcome[1], $outcome[0]],
        'faq' => $faq,
        'risk' => $outcome[1],
        'related' => array_map(static fn($slug) => [$slug, ''], $related),
        'cta' => $cta,
    ];
}
