<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?php echo Theme::siteUrl(); ?>">
            <img src="<?php echo DOMAIN_THEME . 'img/mark.svg'; ?>" alt="">
            <span><?php echo htmlspecialchars($site->title(), ENT_QUOTES, 'UTF-8'); ?><small>TIZANDISH STUDIO</small></span>
        </a>
        <button class="nav-toggle" type="button" data-toggle="collapse" data-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="باز کردن منو">☰</button>
        <nav class="collapse navbar-collapse" id="siteNav" aria-label="ناوبری اصلی">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo Theme::siteUrl(); ?>">خانه</a></li>
                <?php foreach ($staticContent as $staticPage): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $staticPage->permalink(); ?>">
                            <?php echo htmlspecialchars($staticPage->title(), ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</header>
