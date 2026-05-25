<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Page Heroes';
$activePage = 'page-heroes';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $slug  = $_POST['page_slug'] ?? '';
    $head  = trim($_POST['heading'] ?? '');
    $label = trim($_POST['breadcrumb_label'] ?? '');
    $imgC  = trim($_POST['image_current'] ?? '');

    $imgPath = $imgC;
    if (!empty($_FILES['background_image']['name'])) {
        $up = uploadImage($_FILES['background_image'], 'page-heroes');
        if (isset($up['error'])) { flash('error', $up['error']); header('Location: page-heroes.php'); exit; }
        $imgPath = $up['path'];
    }

    $pdo->prepare('UPDATE page_heroes SET heading=?, breadcrumb_label=?, background_image=? WHERE page_slug=?')
        ->execute([$head, $label, $imgPath, $slug]);
    flash('success', 'Page hero saved for "' . htmlspecialchars($slug) . '".');
    header('Location: page-heroes.php'); exit;
}

$pages = $pdo->query('SELECT * FROM page_heroes ORDER BY id')->fetchAll();
require_once '_header.php';
?>

<p style="color:var(--muted);font-size:0.875rem;margin-bottom:1.25rem;">These are the banner sections at the top of inner pages (About Us, Our Team, Gallery).</p>

<?php foreach ($pages as $ph): ?>
<div class="card">
  <div class="card-hd">
    <span class="card-title"><?= ucwords(str_replace('-', ' ', e($ph['page_slug']))) ?> Hero</span>
  </div>
  <div class="card-bd">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="_csrf"          value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="page_slug"      value="<?= e($ph['page_slug']) ?>">
      <input type="hidden" name="image_current"  value="<?= e($ph['background_image'] ?? '') ?>">

      <div class="form-row col2">
        <div class="fg">
          <label>Page Heading (H1)</label>
          <input class="fc" type="text" name="heading" value="<?= e($ph['heading']) ?>" required>
        </div>
        <div class="fg">
          <label>Breadcrumb Label</label>
          <input class="fc" type="text" name="breadcrumb_label" value="<?= e($ph['breadcrumb_label']) ?>">
          <div class="hint">Shows as: Home › <em>label</em></div>
        </div>
      </div>

      <div class="fg">
        <label>Background Image</label>
        <?php if (!empty($ph['background_image'])): ?>
          <img src="../public/<?= e($ph['background_image']) ?>" class="img-current" alt="current"
               onerror="this.src='https://placehold.co/80x54?text=img'" style="display:block;margin-bottom:0.4rem;">
        <?php endif; ?>
        <input class="fc" type="file" name="background_image" accept="image/*" data-preview="ph-prev-<?= e($ph['page_slug']) ?>">
        <img id="ph-prev-<?= e($ph['page_slug']) ?>" class="img-preview" style="display:none" src="" alt="">
      </div>

      <button class="btn btn-primary btn-sm" type="submit">Save</button>
    </form>
  </div>
</div>
<?php endforeach; ?>

<?php require_once '_footer.php'; ?>
