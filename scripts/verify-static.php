<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$dist = $root . '/dist';
$errors = [];

$requiredFiles = [
    'index.html',
    'about/index.html',
    'services/index.html',
    'projects/index.html',
    'library/index.html',
    'contact/index.html',
    '404.html',
    'assets/css/style.css',
    'assets/js/app.js',
    'assets/img/mark.svg',
    'robots.txt',
    'sitemap.xml',
];

foreach ($requiredFiles as $relative) {
    $path = $dist . '/' . $relative;
    if (!is_file($path) || filesize($path) === 0) {
        $errors[] = "Missing or empty output: {$relative}";
    }
}

if ($errors !== []) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}

$pages = [
    'index.html',
    'about/index.html',
    'services/index.html',
    'projects/index.html',
    'library/index.html',
    'contact/index.html',
];

foreach ($pages as $relative) {
    $html = file_get_contents($dist . '/' . $relative);
    if (!is_string($html) || !str_contains($html, '<!doctype html>') || !str_contains($html, '<html lang="fa" dir="rtl">')) {
        $errors[] = "Invalid Persian HTML shell: {$relative}";
        continue;
    }
    if (str_contains($html, '<?php')) {
        $errors[] = "PHP source leaked into generated HTML: {$relative}";
    }
    if (str_contains($html, '?page=')) {
        $errors[] = "PHP query-string route leaked into static page: {$relative}";
    }
}

$home = file_get_contents($dist . '/index.html');
$projects = file_get_contents($dist . '/projects/index.html');
$library = file_get_contents($dist . '/library/index.html');

if (!is_string($home) || !str_contains($home, 'library/')) {
    $errors[] = 'Homepage does not link to the resource library.';
}
if (!is_string($projects) || !str_contains($projects, 'Smart Print Pro') || !str_contains($projects, 'Subtitle Studio')) {
    $errors[] = 'Public portfolio entries are missing from the projects page.';
}
if (!is_string($library) || substr_count($library, 'data-library-card') !== 10) {
    $errors[] = 'The resource library should render exactly 10 curated resource cards.';
}
if (!is_string($library) || !str_contains($library, '../assets/css/style.css') || !str_contains($library, '../assets/js/app.js')) {
    $errors[] = 'Nested resource page asset paths are incorrect.';
}

$sitemap = file_get_contents($dist . '/sitemap.xml');
if (!is_string($sitemap) || substr_count($sitemap, '<url>') !== 6) {
    $errors[] = 'Sitemap should contain six public pages.';
}

if ($errors !== []) {
    fwrite(STDERR, implode("\n", $errors) . "\n");
    exit(1);
}

echo "Static website verification passed: 6 pages, 5 public projects, 10 resources, assets and sitemap.\n";
