<?php
if (!defined('TIZANDISH_APP')) { http_response_code(404); exit; }

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function page_url(string $page = 'home'): string
{
    if (defined('TIZANDISH_STATIC_BUILD') && TIZANDISH_STATIC_BUILD) {
        $depth = max(0, (int)($GLOBALS['TIZANDISH_STATIC_PAGE_DEPTH'] ?? 0));
        $prefix = str_repeat('../', $depth);
        return $page === 'home' ? ($prefix === '' ? './' : $prefix) : $prefix . rawurlencode($page) . '/';
    }

    return $page === 'home' ? './' : './?page=' . rawurlencode($page);
}

function asset_url(string $path): string
{
    $prefix = '';
    if (defined('TIZANDISH_STATIC_BUILD') && TIZANDISH_STATIC_BUILD) {
        $depth = max(0, (int)($GLOBALS['TIZANDISH_STATIC_PAGE_DEPTH'] ?? 0));
        $prefix = str_repeat('../', $depth);
    }

    return $prefix . 'assets/' . ltrim($path, '/');
}
