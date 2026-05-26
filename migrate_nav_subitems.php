<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';

// Create nav_subitems table
$pdo->exec("CREATE TABLE IF NOT EXISTS nav_subitems (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nav_item_id INT NOT NULL,
  label       VARCHAR(100) NOT NULL,
  url         VARCHAR(255) NOT NULL DEFAULT '#',
  sort_order  INT DEFAULT 0,
  active      TINYINT(1) DEFAULT 1
)");
echo "<p>✓ nav_subitems table ready.</p>";

// Seed services into subitems for the services_dropdown nav item
$svcNavItem = $pdo->query("SELECT id FROM nav_items WHERE type='services_dropdown' LIMIT 1")->fetch();
if ($svcNavItem) {
    $navId     = $svcNavItem['id'];
    $existing  = (int) $pdo->prepare('SELECT COUNT(*) FROM nav_subitems WHERE nav_item_id=?')
                            ->execute([$navId]) ? $pdo->query("SELECT COUNT(*) FROM nav_subitems WHERE nav_item_id=$navId")->fetchColumn() : 0;

    if (!$existing) {
        $services = $pdo->query('SELECT title, anchor_id FROM services WHERE active=1 ORDER BY sort_order ASC')->fetchAll();
        $st = $pdo->prepare('INSERT INTO nav_subitems (nav_item_id, label, url, sort_order) VALUES (?, ?, ?, ?)');
        foreach ($services as $i => $svc) {
            $st->execute([$navId, $svc['title'], '#' . $svc['anchor_id'], ($i + 1) * 10]);
        }
        echo "<p>✓ Seeded " . count($services) . " services as nav subitems.</p>";
    } else {
        echo "<p>Subitems already exist for services nav item — skipping seed.</p>";
    }
} else {
    echo "<p>⚠ No services_dropdown nav item found. Run migrate_nav.php first.</p>";
}

echo "<p><strong>Done.</strong> <a href='admin/nav.php'>Go to Navigation admin</a></p>";
