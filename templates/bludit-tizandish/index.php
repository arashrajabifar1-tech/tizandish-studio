<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101016">
    <?php echo Theme::metaTagTitle(); ?>
    <?php echo Theme::metaTagDescription(); ?>
    <?php echo Theme::favicon('img/mark.svg'); ?>
    <?php echo Theme::cssBootstrap(); ?>
    <?php echo Theme::css('css/style.css'); ?>
    <?php Theme::plugins('siteHead'); ?>
</head>
<body>
    <?php Theme::plugins('siteBodyBegin'); ?>
    <?php include(THEME_DIR_PHP . 'navbar.php'); ?>
    <main id="main-content">
        <?php
        if ($url->notFound()) {
            include(THEME_DIR_PHP . '404.php');
        } elseif ($WHERE_AM_I === 'page') {
            include(THEME_DIR_PHP . 'page.php');
        } else {
            include(THEME_DIR_PHP . 'home.php');
        }
        ?>
    </main>
    <?php include(THEME_DIR_PHP . 'footer.php'); ?>
    <?php echo Theme::jquery(); ?>
    <?php echo Theme::jsBootstrap(); ?>
    <?php Theme::plugins('siteBodyEnd'); ?>
</body>
</html>
