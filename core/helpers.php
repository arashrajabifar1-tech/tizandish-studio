<?php
if (!defined('TIZANDISH_APP')) { http_response_code(404); exit; }
function e(string|int|float|null $value): string {
 return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function page_url(string $page='home'): string {
 return $page==='home' ? './' : './?page='.rawurlencode($page);
}
function asset_url(string $path): string {
 return './assets/'.ltrim($path,'/');
}
