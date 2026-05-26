<?php
// Requires: $pdo, $basePath
$hero = $pdo->query('SELECT * FROM hero WHERE id=1')->fetch();
$bgImage = htmlspecialchars($hero['background_image'] ?? 'img/rhodium_hero_photo.jpg');
?>
<section class="hero" id="home" style="background: linear-gradient(135deg,rgba(35,90,124,0.78) 0%,rgba(46,125,50,0.6) 100%), url('<?= $bgImage ?>') center/cover no-repeat;">
  <div class="hero-content">
    <span class="hero-badge"><?= htmlspecialchars($hero['badge_text'] ?? '') ?></span>
    <h1><?= htmlspecialchars($hero['heading'] ?? '') ?></h1>
    <p><?= htmlspecialchars($hero['subheading'] ?? '') ?></p>
    <a href="<?= htmlspecialchars($hero['cta_link'] ?? '#footer') ?>" class="hero-btn">
      <?= htmlspecialchars($hero['cta_text'] ?? 'Book a Consultation') ?> &rarr;
    </a>
  </div>
  <div class="scroll-hint">Scroll</div>
</section>
