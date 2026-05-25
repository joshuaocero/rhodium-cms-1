<?php
/**
 * PHP built-in server router
 * Usage: php -S localhost:8000 router.php   (from rhodium-cms/ directory)
 *
 * PHP's built-in server refuses to serve symlinked files whose realpath falls
 * outside the document root. This router intercepts those static-file requests
 * and streams them directly, bypassing the realpath check.
 */

$uri     = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$docRoot = __DIR__;
$file    = $docRoot . $uri;

// Let PHP handle .php files and real directories normally
if (is_file($file) && str_ends_with($file, '.php')) {
    return false;
}
if (is_dir($file)) {
    return false;
}

// ── Static file resolution ────────────────────────────────────────────────────
$mimeMap = [
    'jpg'   => 'image/jpeg',  'jpeg' => 'image/jpeg',
    'png'   => 'image/png',   'gif'  => 'image/gif',
    'webp'  => 'image/webp',  'ico'  => 'image/x-icon',
    'svg'   => 'image/svg+xml',
    'css'   => 'text/css',    'js'   => 'application/javascript',
    'woff'  => 'font/woff',   'woff2'=> 'font/woff2',
    'ttf'   => 'font/ttf',    'eot'  => 'application/vnd.ms-fontobject',
    'json'  => 'application/json',
    'html'  => 'text/html',   'txt'  => 'text/plain',
];

function serveFile(string $path, array $mimeMap): bool {
    $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = $mimeMap[$ext] ?? 'application/octet-stream';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($path));
    readfile($path);
    return true;
}

// 1. File exists normally (no symlink issue) — serve it
if (is_file($file)) {
    return serveFile($file, $mimeMap);
}

// 2. File lives in the original rhodium/ site (accessed via symlink but blocked)
//    Reconstruct path by stripping the /public prefix (if any) and looking in rhodium/
$rhodiumRoot = dirname(__DIR__) . '/rhodium';
$stripped    = preg_replace('#^/public#', '', $uri); // /public/img/foo.jpg → /img/foo.jpg
$candidate   = $rhodiumRoot . $stripped;

if (is_file($candidate)) {
    return serveFile($candidate, $mimeMap);
}

// 3. Not found anywhere — return 404
http_response_code(404);
return true;
