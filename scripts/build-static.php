<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__);
$dist = $root . '/dist';
$siteUrl = rtrim(getenv('TIZANDISH_SITE_URL') ?: 'https://arashrajabifar1-tech.github.io/tizandish-studio', '/') . '/';

function removeDirectory(string $path): void
{
    if (!is_dir($path)) {
        return;
    }

    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($path, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($path);
}

function copyDirectory(string $source, string $destination): void
{
    if (!is_dir($source)) {
        throw new RuntimeException("Required directory is missing: {$source}");
    }
    if (!is_dir($destination) && !mkdir($destination, 0775, true) && !is_dir($destination)) {
        throw new RuntimeException("Cannot create directory: {$destination}");
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($source, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    foreach ($iterator as $item) {
        $target = $destination . '/' . $iterator->getSubPathName();
        if ($item->isDir()) {
            if (!is_dir($target) && !mkdir($target, 0775, true) && !is_dir($target)) {
                throw new RuntimeException("Cannot create directory: {$target}");
            }
        } else {
            if (!copy($item->getPathname(), $target)) {
                throw new RuntimeException("Cannot copy file: {$target}");
            }
        }
    }
}

function renderPage(string $root, string $page, int $depth): string
{
    $command = [PHP_BINARY, $root . '/scripts/render-static-page.php', $page, (string)$depth];
    $descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
    $process = proc_open($command, $descriptors, $pipes, $root);
    if (!is_resource($process)) {
        throw new RuntimeException('Could not start PHP renderer.');
    }

    fclose($pipes[0]);
    $html = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($process);

    if ($status !== 0 || !is_string($html) || trim($html) === '') {
        throw new RuntimeException("Rendering {$page} failed: " . trim((string)$error));
    }
    if (str_contains($html, 'Warning:') || str_contains($html, 'Fatal error:')) {
        throw new RuntimeException("PHP reported an error while rendering {$page}: " . trim((string)$error));
    }
    return $html;
}

try {
    removeDirectory($dist);
    if (!mkdir($dist, 0775, true) && !is_dir($dist)) {
        throw new RuntimeException('Cannot create dist directory.');
    }

    $pages = [
        'home' => '',
        'about' => 'about',
        'services' => 'services',
        'projects' => 'projects',
        'library' => 'library',
        'contact' => 'contact',
    ];

    foreach ($pages as $page => $directory) {
        $depth = $directory === '' ? 0 : 1;
        $targetDirectory = $directory === '' ? $dist : $dist . '/' . $directory;
        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0775, true) && !is_dir($targetDirectory)) {
            throw new RuntimeException("Cannot create page directory: {$targetDirectory}");
        }
        $html = renderPage($root, $page, $depth);
        $target = $targetDirectory . '/index.html';
        if (file_put_contents($target, $html) === false) {
            throw new RuntimeException("Cannot write page: {$target}");
        }
        echo "Generated {$page}\n";
    }

    $notFound = renderPage($root, '404', 0);
    $baseTag = '<base href="' . htmlspecialchars($siteUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
    $notFound = preg_replace('/<head>/', '<head>' . $baseTag, $notFound, 1) ?? $notFound;
    file_put_contents($dist . '/404.html', $notFound);
    copyDirectory($root . '/assets', $dist . '/assets');
    file_put_contents($dist . '/.nojekyll', '');
    file_put_contents($dist . '/robots.txt', "User-agent: *\nAllow: /\nSitemap: {$siteUrl}sitemap.xml\n");

    $sitemapPaths = ['', 'about/', 'services/', 'projects/', 'library/', 'contact/'];
    $urls = array_map(
        static fn(string $path): string => '  <url><loc>' . htmlspecialchars($siteUrl . $path, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc></url>',
        $sitemapPaths
    );
    $sitemap = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n" .
        "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n" .
        implode("\n", $urls) . "\n</urlset>\n";
    file_put_contents($dist . '/sitemap.xml', $sitemap);

    echo "Static site built successfully at dist/\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Build failed: ' . $exception->getMessage() . "\n");
    exit(1);
}
