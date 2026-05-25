<?php
require_once __DIR__ . '/../config.php';

function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function flash(string $key, ?string $msg = null): ?string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if ($msg !== null) {
        $_SESSION['flash'][$key] = $msg;
        return null;
    }
    $val = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $val;
}

function uploadImage(array $file, string $subfolder = ''): array {
    $uploadDir = UPLOADS_DIR . ($subfolder ? '/' . trim($subfolder, '/') : '');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo    = finfo_open(FILEINFO_MIME_TYPE);
    $mime     = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed, true)) {
        return ['error' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP.'];
    }
    if ($file['size'] > 8 * 1024 * 1024) {
        return ['error' => 'File exceeds 8 MB limit.'];
    }

    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('img_', true) . '.' . $ext;
    $dest     = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['error' => 'Could not save the uploaded file.'];
    }

    $relPath = 'uploads/' . ($subfolder ? trim($subfolder, '/') . '/' : '') . $filename;
    return ['path' => $relPath];
}

function renderFlash(): string {
    $out = '';
    foreach (['success', 'error'] as $type) {
        $msg = flash($type);
        if ($msg) {
            $cls = $type === 'success' ? 'alert-success' : 'alert-error';
            $out .= '<div class="alert ' . $cls . '">' . e($msg) . '</div>';
        }
    }
    return $out;
}
