<?php
// Requires: $pdo
$cards = $pdo->query('SELECT * FROM flip_cards ORDER BY sort_order ASC')->fetchAll();
$about = $pdo->query('SELECT flip_section_eyebrow, flip_section_heading, flip_hint FROM about_us WHERE id=1')->fetch();
?>
<section class="flip-section reveal">
  <div class="flip-section-header">
    <span class="section-eyebrow"><?= htmlspecialchars($about['flip_section_eyebrow'] ?? '') ?></span>
    <h2 class="section-heading"><?= htmlspecialchars($about['flip_section_heading'] ?? '') ?></h2>
  </div>
  <div class="flip-grid">
    <?php foreach ($cards as $card): ?>
    <div class="flip-card">
      <div class="flip-card-inner">
        <div class="flip-front">
          <div class="flip-icon">
            <?php if (!empty($card['front_icon_svg'])): ?>
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <?= $card['front_icon_svg'] ?>
              </svg>
            <?php else: ?>
              <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="9" stroke="currentColor"/></svg>
            <?php endif; ?>
          </div>
          <h3><?= htmlspecialchars($card['front_title']) ?></h3>
          <p><?= htmlspecialchars($card['front_hint'] ?? 'Hover to learn more') ?></p>
        </div>
        <div class="flip-back">
          <h3><?= htmlspecialchars($card['back_title'] ?? $card['front_title']) ?></h3>
          <?php if ($card['back_content_type'] === 'list'): ?>
            <ul>
              <?php foreach (array_filter(array_map('trim', explode("\n", $card['back_content']))) as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p><?= htmlspecialchars($card['back_content'] ?? '') ?></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="flip-hint"><?= htmlspecialchars($about['flip_hint'] ?? 'Hover over each card to reveal details') ?></p>
</section>
