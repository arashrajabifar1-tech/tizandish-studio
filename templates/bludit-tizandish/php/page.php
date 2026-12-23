<section class="page-hero">
    <div class="container">
        <a class="breadcrumb" href="<?php echo Theme::siteUrl(); ?>">خانه</a>
        <h1><?php echo htmlspecialchars($page->title(), ENT_QUOTES, 'UTF-8'); ?></h1>
        <?php if ($page->description()): ?>
            <p><?php echo htmlspecialchars($page->description(), ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
    </div>
</section>
<article class="container article">
    <?php Theme::plugins('pageBegin'); ?>
    <?php if ($page->coverImage()): ?>
        <img class="cover" src="<?php echo $page->coverImage(); ?>" alt="<?php echo htmlspecialchars($page->title(), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
    <?php endif; ?>
    <div class="article-content"><?php echo $page->content(); ?></div>
    <?php Theme::plugins('pageEnd'); ?>
</article>
