<?php
/**
 * Migration: adds page builder tables (pages + page_components).
 * Safe to run on an existing install — uses CREATE TABLE IF NOT EXISTS
 * and only seeds if tables are empty.
 */
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset='.DB_CHARSET, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) { die('DB error: ' . $e->getMessage()); }

$done = []; $errors = [];

// ── Create tables ────────────────────────────────────────────────────────────
$pdo->exec('CREATE TABLE IF NOT EXISTS pages (
    id           INT          AUTO_INCREMENT PRIMARY KEY,
    slug         VARCHAR(100) NOT NULL UNIQUE,
    title        VARCHAR(255) NOT NULL,
    meta_title   VARCHAR(255),
    is_published TINYINT(1)   DEFAULT 1,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB');
$done[] = 'Table pages OK.';

$pdo->exec('CREATE TABLE IF NOT EXISTS page_components (
    id             INT          AUTO_INCREMENT PRIMARY KEY,
    page_id        INT          NOT NULL,
    component_type VARCHAR(50)  NOT NULL,
    config         JSON,
    sort_order     INT          DEFAULT 0,
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE
) ENGINE=InnoDB');
$done[] = 'Table page_components OK.';

// ── Seed default pages ───────────────────────────────────────────────────────
if (!$pdo->query('SELECT COUNT(*) FROM pages')->fetchColumn()) {

    $addPage = $pdo->prepare('INSERT INTO pages (slug,title,is_published) VALUES (?,?,1)');
    $addComp = $pdo->prepare('INSERT INTO page_components (page_id,component_type,config,sort_order) VALUES (?,?,?,?)');

    // ── Home ──
    $addPage->execute(['home','Home']);
    $homeId = $pdo->lastInsertId();
    $addComp->execute([$homeId, 'hero',          null, 1]);
    $addComp->execute([$homeId, 'stats_strip',   null, 2]);
    $addComp->execute([$homeId, 'services_grid', null, 3]);
    $done[] = 'Seeded: Home page (hero + stats_strip + services_grid).';

    // ── About Us ──
    $addPage->execute(['about-us','About Us']);
    $aboutId = $pdo->lastInsertId();
    $addComp->execute([$aboutId, 'page_hero', json_encode([
        'heading'          => 'About Us',
        'breadcrumb_label' => 'About Us',
        'background_image' => 'img/nappy-0fzhWloZ8Rc-unsplash_v2.jpg',
    ]), 1]);
    $addComp->execute([$aboutId, 'about_content', null, 2]);
    $addComp->execute([$aboutId, 'flip_cards',    null, 3]);
    $done[] = 'Seeded: About Us page (page_hero + about_content + flip_cards).';

    // ── Our Team ──
    $addPage->execute(['our-team','Our Team']);
    $teamId = $pdo->lastInsertId();
    $addComp->execute([$teamId, 'page_hero', json_encode([
        'heading'          => 'Our Team',
        'breadcrumb_label' => 'Our Team',
        'background_image' => 'img/our_team_v2.jpg',
    ]), 1]);
    $addComp->execute([$teamId, 'team_display', null, 2]);
    $done[] = 'Seeded: Our Team page (page_hero + team_display).';

    // ── Gallery ──
    $addPage->execute(['gallery','Gallery']);
    $galleryId = $pdo->lastInsertId();
    $addComp->execute([$galleryId, 'page_hero', json_encode([
        'heading'          => 'Photo Gallery',
        'breadcrumb_label' => 'Gallery',
        'background_image' => 'img/our_team_v2.jpg',
    ]), 1]);
    $addComp->execute([$galleryId, 'gallery_slideshow', null, 2]);
    $done[] = 'Seeded: Gallery page (page_hero + gallery_slideshow).';
}

?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Migration — Page Builder</title>
  <style>
    body { font-family:system-ui,sans-serif; background:#f1f5f9; color:#1a1a2e; max-width:640px; margin:3rem auto; padding:0 1.5rem; }
    h1 { font-size:1.4rem; margin-bottom:1.25rem; }
    .ok  { background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; padding:.55rem .9rem; border-radius:8px; margin-bottom:.4rem; font-size:.875rem; }
    .err { background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:.55rem .9rem; border-radius:8px; margin-bottom:.4rem; font-size:.875rem; }
    a.btn { display:inline-block; background:#2E7D32; color:#fff; padding:.6rem 1.4rem; border-radius:8px; text-decoration:none; font-weight:700; margin-top:1rem; }
  </style>
</head>
<body>
  <h1>Migration: Page Builder</h1>
  <?php foreach ($done as $d): ?><div class="ok">✓ <?= htmlspecialchars($d) ?></div><?php endforeach; ?>
  <?php foreach ($errors as $e): ?><div class="err">✗ <?= htmlspecialchars($e) ?></div><?php endforeach; ?>
  <br><a class="btn" href="admin/pages.php">Go to Pages →</a>
</body>
</html>
