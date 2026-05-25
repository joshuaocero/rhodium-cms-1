<?php
// $pdo must be available, $basePath optional
$basePath = $basePath ?? '';
$pf = $pdo->query('SELECT * FROM pre_footer WHERE id=1')->fetch();
$fc = $pdo->query('SELECT * FROM footer_content WHERE id=1')->fetch();
$addressLines = nl2br(htmlspecialchars($pf['address'] ?? ''));
$phoneLines   = nl2br(htmlspecialchars($pf['phone_numbers'] ?? ''));
?>

<div class="pre-footer" id="footer">
  <div>
    <div class="accent-line"></div>
    <h3><?= htmlspecialchars($pf['company_name'] ?? '') ?></h3>
    <p><?= htmlspecialchars($pf['description'] ?? '') ?></p>
  </div>
  <div>
    <h4>Quick Links</h4>
    <a href="<?= $basePath ?>index.php">Home</a>
    <a href="<?= $basePath ?>about-us.php">About Us</a>
    <a href="<?= $basePath ?>our-team.php">Our Team</a>
    <a href="<?= $basePath ?>gallery.php">Gallery</a>
  </div>
  <div>
    <h4>Address</h4>
    <p><?= $addressLines ?></p>
  </div>
  <div>
    <h4>Contact</h4>
    <p><?= $phoneLines ?><br><?= htmlspecialchars($pf['email'] ?? '') ?></p>
  </div>
</div>

<footer>
  <p><?= htmlspecialchars($fc['copyright_text'] ?? '') ?></p>
</footer>
