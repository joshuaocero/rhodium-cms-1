<?php
// Requires: $pdo
$stats = $pdo->query('SELECT * FROM stats ORDER BY sort_order ASC')->fetchAll();
?>
<div class="stats-strip">
  <?php foreach ($stats as $stat): ?>
  <div class="stat-item">
    <span class="stat-number"><?= htmlspecialchars($stat['value']) ?></span>
    <span class="stat-label"><?= htmlspecialchars($stat['label']) ?></span>
  </div>
  <?php endforeach; ?>
</div>
