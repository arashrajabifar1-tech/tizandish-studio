<?php
declare(strict_types=1);
define('TIZANDISH_APP', true);
$site = require __DIR__ . '/config/site.php';
require __DIR__ . '/core/helpers.php';
$services = require __DIR__ . '/content/services.php';
$resources = require __DIR__ . '/content/resources.php';
$featuredResources = array_slice(array_values(array_filter($resources, static fn(array $r): bool => !empty($r['featured']))), 0, 3);
$projects = array_values(array_filter(require __DIR__ . '/content/projects.php', static fn(array $p): bool => !empty($p['visible'])));
$pages = ['home'=>'خانه','about'=>'درباره ما','services'=>'خدمات','projects'=>'پروژه‌ها','library'=>'کتابخانه','contact'=>'ارتباط'];
$requested = $_GET['page'] ?? 'home';
$current = is_string($requested) && isset($pages[$requested]) ? $requested : '404';
if ($current === '404') http_response_code(404);
$title = $current === '404' ? 'صفحه پیدا نشد' : $pages[$current];
$description = $site['description'];
?>
<!doctype html>
<html lang="fa" dir="rtl"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#101016">
<meta name="description" content="<?= e($description) ?>"><meta property="og:title" content="<?= e($title.' | '.$site['name']) ?>"><meta property="og:description" content="<?= e($description) ?>">
<title><?= e($title.' | '.$site['name']) ?></title><link rel="icon" type="image/svg+xml" href="<?= e(asset_url('img/mark.svg')) ?>"><link rel="stylesheet" href="<?= e(asset_url('css/style.css')) ?>">
</head><body><a class="skip" href="#main">رفتن به محتوای اصلی</a>
<header class="header"><div class="wrap head-inner"><a class="brand" href="<?= e(page_url()) ?>"><img src="<?= e(asset_url('img/mark.svg')) ?>" alt=""><span><b><?= e($site['name']) ?></b><small>TIZANDISH STUDIO</small></span></a>
<button class="menu-toggle" aria-expanded="false" aria-controls="nav" aria-label="باز کردن منو"><i></i><i></i><i></i></button>
<nav id="nav"><?php foreach($pages as $key=>$label): if($key==='home' && $current==='404') continue; ?><a class="<?= $current===$key?'active':'' ?>" href="<?= e(page_url($key)) ?>"><?= e($label) ?></a><?php endforeach; ?></nav></div></header>
<?php if($current==='home'): ?>
<main id="main"><section class="hero"><div class="wrap hero-grid"><div><span class="kicker"><i></i> استودیو مستقل طراحی و توسعه</span><h1>ایده‌ها را به<br><em>تجربه‌های دیجیتال</em><br>تبدیل می‌کنیم.</h1><p><?= e($site['description']) ?> تمرکز ما روی محصولاتی است که کاربردی، سریع و قابل‌اعتماد باشند.</p><div class="actions"><a class="btn primary" href="<?= e(page_url('projects')) ?>">دیدن پروژه‌ها ←</a><a class="btn ghost" href="<?= e(page_url('about')) ?>">آشنایی با تیزاندیش</a></div><div class="note"><i></i> ایده، طراحی، توسعه و بهبود</div></div><div class="art"><div class="orbit one"></div><div class="orbit two"></div><div class="art-core"><img src="<?= e(asset_url('img/mark.svg')) ?>" alt="نشان تیزاندیش"></div><b class="chip c1">IDEA</b><b class="chip c2">BUILD</b><b class="chip c3">REFINE</b></div></div><div class="wrap strip"><span>DESIGN</span><b></b><span>DEVELOP</span><b></b><span>IMPROVE</span></div></section>
<section class="section"><div class="wrap intro"><div><span class="kicker">01 / رویکرد ما</span><h2>از مسئله شروع می‌کنیم،<br><small>نه از شلوغی ابزارها.</small></h2></div><p>هر قابلیت باید دلیل روشنی برای وجود داشتن داشته باشد. به‌جای انباشتن ابزار و وابستگی، راهکارهای سبک، منظم و قابل‌توسعه می‌سازیم. <a href="<?= e(page_url('about')) ?>">بیشتر درباره ما ←</a></p></div></section>
<section class="section muted"><div class="wrap"><div class="section-head"><div><span class="kicker">02 / توانمندی‌ها</span><h2>چه کارهایی انجام می‌دهیم؟</h2></div><a href="<?= e(page_url('services')) ?>">همه خدمات ←</a></div><div class="cards"><?php foreach(array_slice($services,0,3) as $s): ?><article class="card"><small><?= e($s['number']) ?></small><h3><?= e($s['title']) ?></h3><p><?= e($s['description']) ?></p><div class="tags"><?php foreach($s['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div></article><?php endforeach; ?></div></div></section>
<section class="section"><div class="wrap"><div class="section-head"><div><span class="kicker">03 / کتابخانه منابع</span><h2>از ابزارهای آماده، هوشمندانه استفاده کنیم.</h2></div><a href="<?= e(page_url('library')) ?>">مرور کتابخانه ←</a></div><div class="cards resource-teasers"><?php foreach($featuredResources as $r): ?><article class="card"><small><?= e($r['category_label']) ?></small><h3><?= e($r['title']) ?></h3><p><?= e($r['description']) ?></p><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener noreferrer">منبع رسمی ←</a></article><?php endforeach; ?></div></div></section>
<section class="section muted"><div class="wrap"><div class="section-head"><div><span class="kicker">04 / گزیده پروژه‌ها</span><h2>محصولاتی که ساخته‌ایم.</h2></div><a href="<?= e(page_url('projects')) ?>">همه پروژه‌ها ←</a></div><div class="cards resource-teasers"><?php foreach(array_slice($projects,0,3) as $p): ?><article class="card"><small><?= e($p['category']) ?></small><h3><?= e($p['title']) ?></h3><p><?= e($p['description']) ?></p><span class="status"><?= e($p['status']) ?></span><p><a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer">مشاهده مخزن پروژه ←</a></p></article><?php endforeach; ?></div></div></section>
<section class="section"><div class="wrap cta"><div><span class="kicker">05 / شروع همکاری</span><h2>یک ایده خوب در ذهن داری؟</h2><p>بیایید آن را به یک محصول قابل استفاده تبدیل کنیم.</p></div><a class="btn primary" href="<?= e(page_url('contact')) ?>">ارتباط با تیزاندیش ←</a></div></section></main>
<?php elseif($current==='about'): ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">درباره استودیو</span><h1>تیزاندیش؛ جایی برای<br><em>ایده‌های قابل ساخت.</em></h1><p>یک استودیوی مستقل برای طراحی و توسعه وب‌سایت‌ها، ابزارهای نرم‌افزاری و تجربه‌های دیجیتال.</p></div></section><section class="section"><div class="wrap prose"><h2>نگاه ما به ساخت محصول</h2><p>هر پروژه را با شناخت مسئله و مشخص کردن نتیجه مورد انتظار آغاز می‌کنیم. بعد سراغ انتخاب ابزار و معماری می‌رویم؛ نه برعکس.</p><p>سادگی، سرعت، امنیت، دسترس‌پذیری و امکان نگه‌داری، بخشی از کیفیت محصول هستند؛ نه کارهایی که به انتهای پروژه موکول شوند.</p><p>وقتی ابزار متن‌باز مناسبی وجود دارد، اول آن را بررسی می‌کنیم و فقط در صورت نیاز سراغ ساخت راهکار تازه می‌رویم.</p></div></section></main>
<?php elseif($current==='services'): ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">خدمات استودیو</span><h1>از طرح اولیه تا<br><em>محصول قابل استفاده.</em></h1><p>زمینه‌های فعالیت استودیو؛ قابل ویرایش در content/services.php</p></div></section><section class="section"><div class="wrap cards two"><?php foreach($services as $s): ?><article class="card"><small><?= e($s['number']) ?></small><h3><?= e($s['title']) ?></h3><p><?= e($s['description']) ?></p><div class="tags"><?php foreach($s['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div></article><?php endforeach; ?></div></section></main>
<?php elseif($current==='projects'): ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">آرشیو پروژه‌ها</span><h1>چیزهایی که<br><em>در حال ساختن‌شان هستیم.</em></h1><p>چند نمونه از پروژه‌های عمومی استودیو؛ برای جزئیات فنی و نسخه‌ها به مخزن هر پروژه سر بزن.</p></div></section><section class="section"><div class="wrap"><?php if($projects): ?><div class="cards two"><?php foreach($projects as $p): ?><article class="card"><small><?= e($p['category']) ?></small><h3><?= e($p['title']) ?></h3><p><?= e($p['description']) ?></p><span class="status"><?= e($p['status']) ?></span><?php if($p['url']!==''): ?><p><a href="<?= e($p['url']) ?>" target="_blank" rel="noopener noreferrer">مشاهده پروژه ←</a></p><?php endif; ?></article><?php endforeach; ?></div><?php else: ?><div class="empty"><h2>ویترین پروژه‌ها در حال آماده‌سازی است.</h2><p>برای نمایش یک پروژه، مقدار <code>visible</code> آن را در content/projects.php برابر true قرار بده.</p></div><?php endif; ?></div></section></main>
<?php elseif($current==='library'): ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">کتابخانه تیزاندیش</span><h1>به‌جای شروع از صفر،<br><em>از تجربه‌های آماده استفاده کن.</em></h1><p>مجموعه‌ای گزینش‌شده از CMSها، قالب‌ها، رابط‌های کاربری و ابزارهای متن‌باز. هر مورد به منبع اصلی خودش پیوند دارد؛ پیش از استفاده، مجوز و سازگاری آن را بررسی کن.</p></div></section>
<section class="section"><div class="wrap"><div class="library-toolbar"><label class="library-search-wrap" for="library-search"><span>جست‌وجو در کتابخانه</span><input id="library-search" class="library-search" type="search" data-library-search placeholder="مثلاً PHP، قالب، داشبورد..." autocomplete="off"></label>
<div class="library-filters" aria-label="فیلتر دسته‌بندی منابع">
<button type="button" class="filter-chip active" data-library-filter="all" aria-pressed="true">همه</button>
<button type="button" class="filter-chip" data-library-filter="cms" aria-pressed="false">CMS</button>
<button type="button" class="filter-chip" data-library-filter="templates" aria-pressed="false">قالب‌ها</button>
<button type="button" class="filter-chip" data-library-filter="ui" aria-pressed="false">رابط کاربری</button>
<button type="button" class="filter-chip" data-library-filter="plugins" aria-pressed="false">افزونه‌ها</button>
<button type="button" class="filter-chip" data-library-filter="tools" aria-pressed="false">ابزارها</button>
</div></div>
<div class="library-results-head"><span class="kicker">منابع منتخب</span><span class="library-count" data-library-count role="status" aria-live="polite"><?= count($resources) ?> منبع</span></div>
<div class="cards two library-grid" id="library-grid">
<?php foreach($resources as $r): $searchText = implode(' ', array_merge([$r['title'],$r['category_label'],$r['description'],$r['source'],$r['note']],$r['tags'])); ?>
<article class="card library-card" data-library-card data-category="<?= e($r['category']) ?>" data-search="<?= e($searchText) ?>">
<div class="library-card-meta"><small><?= e($r['category_label']) ?></small><span><?= e($r['source']) ?></span></div>
<h2><?= e($r['title']) ?></h2><p><?= e($r['description']) ?></p>
<div class="tags"><?php foreach($r['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div>
<p class="library-note"><?= e($r['note']) ?></p>
<a class="library-link" href="<?= e($r['url']) ?>" target="_blank" rel="noopener noreferrer">مشاهده منبع اصلی <span aria-hidden="true">↗</span></a>
</article>
<?php endforeach; ?>
</div>
<div class="empty library-empty" data-library-empty hidden><h2>موردی پیدا نشد.</h2><p>عبارت دیگری جست‌وجو کن یا فیلتر دسته‌بندی را تغییر بده.</p></div>
<p class="library-disclaimer">این صفحه فهرست منابع است، نه بسته بازتوزیع سورس دیگران. کد، قالب یا افزونه ثالث بدون بررسی مجوز، امنیت، وابستگی‌ها و سازگاری در این مخزن کپی نمی‌شود.</p>
</div></section></main>
<?php elseif($current==='contact'): ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">ارتباط با ما</span><h1>برای شروع یک کار خوب،<br><em>گفت‌وگو کنیم.</em></h1><p>راه‌های ارتباطی عمومی را در config/site.php وارد کن تا نمایش داده شوند.</p></div></section><section class="section"><div class="wrap cards two"><article class="card"><small>EMAIL</small><h3>ایمیل</h3><?php if($site['email']!==''): ?><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a><?php else: ?><p>هنوز تنظیم نشده است.</p><?php endif; ?></article><article class="card"><small>SOCIAL</small><h3>شبکه‌های اجتماعی</h3><div class="tags"><?php foreach(['telegram'=>'تلگرام','instagram'=>'اینستاگرام','rubika'=>'روبیکا','github'=>'گیت‌هاب'] as $k=>$label): if($site[$k]!==''): ?><a href="<?= e($site[$k]) ?>" target="_blank" rel="noopener noreferrer"><?= e($label) ?></a><?php endif; endforeach; ?></div></article></div></section></main>
<?php else: ?>
<main id="main"><section class="page-hero"><div class="wrap"><span class="kicker">خطای 404</span><h1>این صفحه<br><em>اینجا نیست.</em></h1><p>نشانی را بررسی کن یا به صفحه اصلی برگرد.</p><a class="btn primary" href="<?= e(page_url()) ?>">بازگشت به خانه</a></div></section></main>
<?php endif; ?>
<footer class="footer"><div class="wrap foot-top"><div><b><?= e($site['name']) ?> · TIZANDISH</b><p>ساختنِ ساده‌تر، فکر کردنِ عمیق‌تر.</p></div><div><?php if($site['github']!==''): ?><a href="<?= e($site['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub</a><?php endif; ?><?php if($site['telegram']!==''): ?><a href="<?= e($site['telegram']) ?>" target="_blank" rel="noopener noreferrer">تلگرام</a><?php endif; ?><?php if($site['instagram']!==''): ?><a href="<?= e($site['instagram']) ?>" target="_blank" rel="noopener noreferrer">اینستاگرام</a><?php endif; ?><?php if($site['rubika']!==''): ?><a href="<?= e($site['rubika']) ?>" target="_blank" rel="noopener noreferrer">روبیکا</a><?php endif; ?></div></div><div class="wrap foot-bottom">© <span id="year">2026</span> <?= e($site['name']) ?> <span>طراحی‌شده برای وب فارسی</span></div></footer>
<script src="<?= e(asset_url('js/app.js')) ?>" defer></script></body></html>
