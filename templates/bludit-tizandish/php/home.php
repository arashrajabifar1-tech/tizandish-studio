<section class="hero">
    <div class="container hero-inner">
        <span class="eyebrow">استودیو مستقل طراحی و توسعه</span>
        <h1>ایده‌ها را به<br><em>تجربه‌های دیجیتال</em><br>تبدیل می‌کنیم.</h1>
        <?php if ($site->description()): ?>
            <p class="hero-description"><?php echo htmlspecialchars($site->description(), ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>
</section>
<section class="container content-list">
    <?php if (empty($content)): ?>
        <div class="empty-state">هنوز محتوایی منتشر نشده است.</div>
    <?php endif; ?>
    <?php foreach ($content as $item): ?>
        <article class="content-card">
            <?php Theme::plugins('pageBegin'); ?>
            <h2><a href="<?php echo $item->permalink(); ?>"><?php echo htmlspecialchars($item->title(), ENT_QUOTES, 'UTF-8'); ?></a></h2>
            <?php if ($item->description()): ?>
                <p class="muted"><?php echo htmlspecialchars($item->description(), ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>
            <div class="content-excerpt"><?php echo $item->contentBreak(); ?></div>
            <?php if ($item->readMore()): ?>
                <a class="read-more" href="<?php echo $item->permalink(); ?>">ادامه مطلب ←</a>
            <?php endif; ?>
            <?php Theme::plugins('pageEnd'); ?>
        </article>
    <?php endforeach; ?>
    <?php if (Paginator::numberOfPages() > 1): ?>
        <nav class="pagination-wrap" aria-label="صفحه‌بندی">
            <?php if (Paginator::showPrev()): ?>
                <a href="<?php echo Paginator::previousPageUrl(); ?>">صفحه قبلی</a>
            <?php endif; ?>
            <span><?php echo Paginator::currentPage(); ?> / <?php echo Paginator::numberOfPages(); ?></span>
            <?php if (Paginator::showNext()): ?>
                <a href="<?php echo Paginator::nextPageUrl(); ?>">صفحه بعدی</a>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
</section>
