<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Hero Banner';
$activePage = 'hero';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $fields = ['badge_text','heading','subheading','cta_text','cta_link'];
    $data   = [];
    foreach ($fields as $f) $data[$f] = trim($_POST[$f] ?? '');

    // Handle image upload
    if (!empty($_FILES['background_image']['name'])) {
        $up = uploadImage($_FILES['background_image'], 'hero');
        if (isset($up['error'])) {
            flash('error', $up['error']);
        } else {
            $data['background_image'] = $up['path'];
        }
    } else {
        $data['background_image'] = trim($_POST['background_image_current'] ?? '');
    }

    $pdo->prepare('UPDATE hero SET badge_text=?, heading=?, subheading=?, cta_text=?, cta_link=?, background_image=? WHERE id=1')
        ->execute(array_values($data));
    flash('success', 'Hero section saved.');
    header('Location: hero.php');
    exit;
}

$hero = $pdo->query('SELECT * FROM hero WHERE id=1')->fetch();
require_once '_header.php';
?>

<div class="card">
  <div class="card-hd">
    <span class="card-title">Edit Homepage Hero</span>
  </div>
  <div class="card-bd">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="_csrf" value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="background_image_current" value="<?= e($hero['background_image'] ?? '') ?>">

      <div class="form-row col2">
        <div class="fg">
          <label>Badge Text</label>
          <input class="fc" type="text" name="badge_text" value="<?= e($hero['badge_text'] ?? '') ?>" placeholder="Uganda's Premier Mental Health Specialists">
        </div>
        <div class="fg">
          <label>CTA Button Text</label>
          <input class="fc" type="text" name="cta_text" value="<?= e($hero['cta_text'] ?? '') ?>" placeholder="Book a Consultation →">
        </div>
      </div>

      <div class="fg">
        <label>Main Heading</label>
        <input class="fc" type="text" name="heading" value="<?= e($hero['heading'] ?? '') ?>" placeholder="Private Comprehensive Specialist Mental Health Care">
      </div>

      <div class="fg">
        <label>Subheading / Description</label>
        <textarea class="fc" name="subheading" rows="3" placeholder="We provide evidence-based mental health care..."><?= e($hero['subheading'] ?? '') ?></textarea>
      </div>

      <div class="fg">
        <label>CTA Link (e.g. #footer)</label>
        <input class="fc" type="text" name="cta_link" value="<?= e($hero['cta_link'] ?? '') ?>" placeholder="#footer">
      </div>

      <div class="fg">
        <label>Background Image</label>
        <?php if (!empty($hero['background_image'])): ?>
          <div style="margin-bottom:0.5rem;">
            <img class="img-current" src="../public/<?= e($hero['background_image']) ?>" alt="Current hero image"
                 onerror="this.src='https://placehold.co/220x130?text=Image'">
            <span style="font-size:0.78rem;color:var(--muted);margin-left:0.5rem;">Current image</span>
          </div>
        <?php endif; ?>
        <input class="fc" type="file" name="background_image" accept="image/*" data-preview="hero-preview">
        <img id="hero-preview" class="img-preview" style="display:none" src="" alt="Preview">
        <div class="hint">Upload a new image to replace the current one (JPG/PNG/WEBP, max 8 MB)</div>
      </div>

      <button class="btn btn-primary" type="submit">Save Hero</button>
    </form>
  </div>
</div>

<?php require_once '_footer.php'; ?>
