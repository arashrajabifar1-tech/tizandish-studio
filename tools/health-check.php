<?php
declare(strict_types=1);

/*
 * CLI-only sanity check for the Tizandish Studio starter.
 * Run: php tools/health-check.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = dirname(__DIR__);
$required = [
    'index.php',
    'config/site.php',
    'core/helpers.php',
    'content/services.php',
    'content/projects.php',
    'assets/css/style.css',
    'assets/js/app.js',
    'assets/img/mark.svg',
];
$failed = false;
echo "Tizandish Studio health check\n";
echo "PHP: " . PHP_VERSION . "\n";
if (PHP_VERSION_ID < 80000) {
    $failed = true;
    echo "[FAIL] PHP 8.0+ required\n";
} else {
    echo "[ OK ] PHP version\n";
}
foreach ($required as $file) {
    $ok = is_file($root . DIRECTORY_SEPARATOR . $file);
    echo ($ok ? '[ OK ] ' : '[FAIL] ') . $file . "\n";
    $failed = $failed || !$ok;
}
foreach (['json', 'mbstring', 'curl', 'gd', 'zip', 'dom'] as $extension) {
    echo (extension_loaded($extension) ? '[ OK ] ' : '[INFO] Optional extension missing: ') . $extension . "\n";
}
exit($failed ? 1 : 0);
