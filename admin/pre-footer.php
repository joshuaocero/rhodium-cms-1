<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Pre-footer & Footer';
$activePage = 'pre-footer';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $company   = trim($_POST['company_name']    ?? '');
    $desc      = trim($_POST['description']     ?? '');
    $address   = trim($_POST['address']         ?? '');
    $phones    = trim($_POST['phone_numbers']   ?? '');
    $email     = trim($_POST['email']           ?? '');
    $copyright = trim($_POST['copyright_text']  ?? '');

    $pdo->prepare('UPDATE pre_footer SET company_name=?,description=?,address=?,phone_numbers=?,email=? WHERE id=1')
        ->execute([$company,$desc,$address,$phones,$email]);
    $pdo->prepare('UPDATE footer_content SET copyright_text=? WHERE id=1')
        ->execute([$copyright]);
    flash('success', 'Footer content saved.');
    header('Location: pre-footer.php'); exit;
}

$pf = $pdo->query('SELECT * FROM pre_footer WHERE id=1')->fetch();
$fc = $pdo->query('SELECT * FROM footer_content WHERE id=1')->fetch();
require_once '_header.php';
?>

<div class="card">
  <div class="card-hd"><span class="card-title">Pre-footer Content</span></div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

      <div class="fg">
        <label>Company Name</label>
        <input class="fc" type="text" name="company_name" value="<?= e($pf['company_name'] ?? '') ?>" placeholder="Rhodium Mental Health Specialists">
      </div>

      <div class="fg">
        <label>Company Description</label>
        <textarea class="fc" name="description" rows="3"><?= e($pf['description'] ?? '') ?></textarea>
      </div>

      <div class="form-row col2">
        <div class="fg">
          <label>Address (use line breaks for multiple lines)</label>
          <textarea class="fc" name="address" rows="3" placeholder="Plot 11 Binayomba Road&#10;Bugolobi, Kampala&#10;Uganda"><?= e($pf['address'] ?? '') ?></textarea>
        </div>
        <div class="fg">
          <label>Phone Numbers (use line breaks for multiple)</label>
          <textarea class="fc" name="phone_numbers" rows="3" placeholder="+256 394 894 252&#10;+256 200 904 485"><?= e($pf['phone_numbers'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="fg">
        <label>Email Address</label>
        <input class="fc" type="email" name="email" value="<?= e($pf['email'] ?? '') ?>" placeholder="info@rhodiumhospital.org">
      </div>

      <hr style="border:none;border-top:1px solid var(--border);margin:1.25rem 0;">

      <div class="fg">
        <label>Footer Copyright Text</label>
        <input class="fc" type="text" name="copyright_text" value="<?= e($fc['copyright_text'] ?? '') ?>" placeholder="© 2025 Rhodium Mental Health Specialists · All rights reserved.">
        <div class="hint">Displayed in the green footer bar at the bottom of every page.</div>
      </div>

      <button class="btn btn-primary" type="submit">Save Footer Content</button>
    </form>
  </div>
</div>

<?php require_once '_footer.php'; ?>
