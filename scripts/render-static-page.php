<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$page = isset($argv[1]) && is_string($argv[1]) ? $argv[1] : 'home';
$depth = isset($argv[2]) ? (int)$argv[2] : 0;

if ($page !== 'home' && !in_array($page, ['about', 'services', 'projects', 'library', 'contact', '404'], true)) {
    fwrite(STDERR, "Unsupported page: {$page}\n");
    exit(2);
}

define('TIZANDISH_STATIC_BUILD', true);
$GLOBALS['TIZANDISH_STATIC_PAGE_DEPTH'] = max(0, $depth);
$_GET['page'] = $page;
require $root . '/index.php';
