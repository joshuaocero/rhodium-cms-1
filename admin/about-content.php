<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'About Us Text';
$activePage = 'about';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $eyebrow   = trim($_POST['eyebrow']     ?? '');
    $heading   = trim($_POST['heading']     ?? '');
    $body1     = trim($_POST['body_para1']  ?? '');
    $body2     = trim($_POST['body_para2']  ?? '');
    $quote     = trim($_POST['pull_quote']  ?? '');
    $fh        = trim($_POST['flip_heading'] ?? '');
    $fe        = trim($_POST['flip_eyebrow'] ?? '');
    $flip_hint = trim($_POST['flip_hint']   ?? '');

    $pdo->prepare('UPDATE about_us SET eyebrow=?,heading=?,body_para1=?,body_para2=?,pull_quote=?,flip_section_eyebrow=?,flip_section_heading=?,flip_hint=? WHERE id=1')
        ->execute([$eyebrow,$heading,$body1,$body2,$quote,$fe,$fh,$flip_hint]);
    flash('success', 'About Us content saved.');
    header('Location: about-content.php'); exit;
}

$row = $pdo->query('SELECT * FROM about_us WHERE id=1')->fetch();
require_once '_header.php';
?>

<div class="card">
  <div class="card-hd"><span class="card-title">"Who We Are" Section</span></div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">

      <div class="form-row col2">
        <div class="fg">
          <label>Eyebrow Label</label>
          <input class="fc" type="text" name="eyebrow" value="<?= e($row['eyebrow'] ?? '') ?>" placeholder="Our Story">
        </div>
        <div class="fg">
          <label>Section Heading</label>
          <input class="fc" type="text" name="heading" value="<?= e($row['heading'] ?? '') ?>" placeholder="Who We Are">
        </div>
      </div>

      <div class="fg">
        <label>Body Paragraph 1</label>
        <textarea class="fc" name="body_para1" rows="4"><?= e($row['body_para1'] ?? '') ?></textarea>
      </div>

      <div class="fg">
        <label>Body Paragraph 2</label>
        <textarea class="fc" name="body_para2" rows="4"><?= e($row['body_para2'] ?? '') ?></textarea>
      </div>

      <div class="fg">
        <label>Pull Quote</label>
        <textarea class="fc" name="pull_quote" rows="2"><?= e($row['pull_quote'] ?? '') ?></textarea>
        <div class="hint">Displayed as a highlighted blockquote</div>
      </div>

      <hr style="border:none;border-top:1px solid var(--border);margin:1.25rem 0;">

      <div class="form-row col2">
        <div class="fg">
          <label>Flip Section Eyebrow</label>
          <input class="fc" type="text" name="flip_eyebrow" value="<?= e($row['flip_section_eyebrow'] ?? '') ?>" placeholder="Our Foundation">
        </div>
        <div class="fg">
          <label>Flip Section Heading</label>
          <input class="fc" type="text" name="flip_heading" value="<?= e($row['flip_section_heading'] ?? '') ?>" placeholder="Vision, Mission &amp; Values">
        </div>
      </div>

      <div class="fg">
        <label>Flip Cards Hint Text</label>
        <input class="fc" type="text" name="flip_hint" value="<?= e($row['flip_hint'] ?? '') ?>" placeholder="Hover over each card to reveal details">
      </div>

      <button class="btn btn-primary" type="submit">Save About Content</button>
    </form>
  </div>
</div>

<?php require_once '_footer.php'; ?>
