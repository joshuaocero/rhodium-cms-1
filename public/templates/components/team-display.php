<?php
// Requires: $pdo
$categories = $pdo->query('SELECT * FROM team_categories ORDER BY sort_order ASC')->fetchAll();
$allMembers = $pdo->query('SELECT * FROM team_members ORDER BY sort_order ASC')->fetchAll();
$byCategory = [];
foreach ($allMembers as $m) $byCategory[$m['category_id']][] = $m;
?>
<div class="team-wrap">
  <?php foreach ($categories as $cat): ?>
    <?php $members = $byCategory[$cat['id']] ?? []; ?>
    <?php if (empty($members)) continue; ?>
    <div class="team-category reveal">
      <div class="category-label">
        <h2><?= htmlspecialchars($cat['name']) ?></h2>
        <span class="count-badge"><?= count($members) ?></span>
      </div>
      <div class="team-grid">
        <?php foreach ($members as $m): ?>
        <div class="member-card">
          <div class="member-photo-ring">
            <img src="<?= htmlspecialchars($m['image'] ?? 'img/placeholder_male.jpg') ?>"
                 alt="<?= htmlspecialchars($m['name']) ?>"
                 onerror="this.src='img/placeholder_male.jpg'" />
          </div>
          <h4><?= htmlspecialchars($m['name']) ?></h4>
          <p><?= nl2br(htmlspecialchars($m['title'] ?? '')) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<script>
(function(){
  const obs = new IntersectionObserver((entries) => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('visible'), i * 120);
        obs.unobserve(e.target);
      }
    });
  }, { threshold: 0.08 });
  document.querySelectorAll('.team-category.reveal').forEach(el => obs.observe(el));
})();
</script>
