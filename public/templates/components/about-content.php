<?php
// Requires: $pdo
$about = $pdo->query('SELECT * FROM about_us WHERE id=1')->fetch();
?>
<main>
  <section class="who-section reveal">
    <span class="section-eyebrow"><?= htmlspecialchars($about['eyebrow'] ?? '') ?></span>
    <h2 class="section-heading"><?= htmlspecialchars($about['heading'] ?? '') ?></h2>
    <?php if (!empty($about['body_para1'])): ?>
      <p class="who-body"><?= htmlspecialchars($about['body_para1']) ?></p>
    <?php endif; ?>
    <?php if (!empty($about['body_para2'])): ?>
      <p class="who-body"><?= htmlspecialchars($about['body_para2']) ?></p>
    <?php endif; ?>
    <?php if (!empty($about['pull_quote'])): ?>
      <blockquote class="pull-quote">"<?= htmlspecialchars($about['pull_quote']) ?>"</blockquote>
    <?php endif; ?>
  </section>
</main>
