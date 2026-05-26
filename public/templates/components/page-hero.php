<?php
// Requires: $cfg (array with heading, breadcrumb_label, background_image), $basePath
$heading   = htmlspecialchars($cfg['heading']          ?? '');
$crumb     = htmlspecialchars($cfg['breadcrumb_label'] ?? $heading);
$bgImage   = htmlspecialchars($cfg['background_image'] ?? 'img/our_team_v2.jpg');
?>
<section class="page-hero" style="background: url('<?= $bgImage ?>') center/cover no-repeat;">
  <div class="page-hero-content">
    <p class="breadcrumb"><a href="<?= $basePath ?>index.php">Home</a><span>&rsaquo;</span><?= $crumb ?></p>
    <h1><?= $heading ?></h1>
  </div>
</section>
