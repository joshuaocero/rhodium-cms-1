<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS nav_items (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  label      VARCHAR(100) NOT NULL,
  type       ENUM('page','services_dropdown','anchor','external') NOT NULL DEFAULT 'page',
  page_slug  VARCHAR(100) DEFAULT NULL,
  url        VARCHAR(255) DEFAULT NULL,
  sort_order INT DEFAULT 0,
  active     TINYINT(1) DEFAULT 1
)");

$exists = (int) $pdo->query('SELECT COUNT(*) FROM nav_items')->fetchColumn();
if (!$exists) {
    $pdo->exec("INSERT INTO nav_items (label, type, page_slug, url, sort_order) VALUES
        ('Home',      'page',               'home',     NULL,     10),
        ('About',     'page',               'about-us', NULL,     20),
        ('Services',  'services_dropdown',  NULL,       NULL,     30),
        ('Our Team',  'page',               'our-team', NULL,     40),
        ('Gallery',   'page',               'gallery',  NULL,     50),
        ('Contact',   'anchor',             NULL,       '#footer', 60)
    ");
    echo "<p>✓ Seeded default nav items.</p>";
} else {
    echo "<p>Nav items already exist — skipping seed.</p>";
}

echo "<p><strong>Nav migration complete.</strong> <a href='admin/'>Go to admin</a></p>";
