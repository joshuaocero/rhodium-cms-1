<?php
// Router for PHP built-in server — resolves symlinked static assets
$path = $_SERVER['REQUEST_URI'];
$path = strtok($path, '?');
$file = __DIR__ . $path;

// Resolve symlinks manually for static files
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    $real = realpath($file);
    if ($real !== false) {
        $ext = strtolower(pathinfo($real, PATHINFO_EXTENSION));
        $mimes = [
            'jpg'  => 'image/jpeg', 'jpeg' => 'image/jpeg',
            'png'  => 'image/png',  'gif'  => 'image/gif',
            'webp' => 'image/webp', 'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
            'css'  => 'text/css',   'js'   => 'application/javascript',
            'woff' => 'font/woff',  'woff2'=> 'font/woff2',
            'ttf'  => 'font/ttf',   'eot'  => 'application/vnd.ms-fontobject',
        ];
        if (isset($mimes[$ext])) {
            header('Content-Type: ' . $mimes[$ext]);
            readfile($real);
            return true;
        }
    }
}

// Fall through to normal PHP handling
return false;
