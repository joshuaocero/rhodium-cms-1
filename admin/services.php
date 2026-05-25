<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Services';
$activePage = 'services';

// Save (add or edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action    = $_POST['action'] ?? '';
    $id        = (int)($_POST['service_id'] ?? 0);
    $title     = trim($_POST['title'] ?? '');
    $desc      = trim($_POST['description'] ?? '');
    $anchor    = trim($_POST['anchor_id'] ?? '');
    $anchor    = preg_replace('/[^a-z0-9\-]/', '', strtolower($anchor));
    $imgCurrent = trim($_POST['image_current'] ?? '');

    $imgPath = $imgCurrent;
    if (!empty($_FILES['image']['name'])) {
        $up = uploadImage($_FILES['image'], 'services');
        if (isset($up['error'])) { flash('error', $up['error']); header('Location: services.php'); exit; }
        $imgPath = $up['path'];
    }

    if ($action === 'add') {
        $order = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM services')->fetchColumn();
        $pdo->prepare('INSERT INTO services (title,description,image,anchor_id,sort_order,active) VALUES (?,?,?,?,?,1)')
            ->execute([$title,$desc,$imgPath,$anchor,$order]);
        flash('success', 'Service added.');
    } elseif ($action === 'edit' && $id) {
        $pdo->prepare('UPDATE services SET title=?,description=?,image=?,anchor_id=? WHERE id=?')
            ->execute([$title,$desc,$imgPath,$anchor,$id]);
        flash('success', 'Service updated.');
    } elseif ($action === 'delete' && $id) {
        $pdo->prepare('DELETE FROM services WHERE id=?')->execute([$id]);
        flash('success', 'Service deleted.');
    } elseif ($action === 'reorder') {
        foreach (($_POST['order'] ?? []) as $sid => $ord) {
            $pdo->prepare('UPDATE services SET sort_order=? WHERE id=?')->execute([(int)$ord,(int)$sid]);
        }
        flash('success', 'Order saved.');
    }
    header('Location: services.php'); exit;
}

$services = $pdo->query('SELECT * FROM services ORDER BY sort_order ASC')->fetchAll();
$editId   = (int)($_GET['edit'] ?? 0);
$editing  = null;
if ($editId) $editing = $pdo->prepare('SELECT * FROM services WHERE id=?') ? ($s = $pdo->prepare('SELECT * FROM services WHERE id=?')) && $s->execute([$editId]) ? $s->fetch() : null : null;
// Simpler:
if ($editId) {
    $st = $pdo->prepare('SELECT * FROM services WHERE id=?');
    $st->execute([$editId]);
    $editing = $st->fetch();
}

require_once '_header.php';
?>

<!-- Add / Edit Form -->
<div class="card">
  <div class="card-hd">
    <span class="card-title"><?= $editing ? 'Edit Service' : 'Add New Service' ?></span>
    <?php if ($editing): ?>
      <a href="services.php" class="btn btn-ghost btn-sm">Cancel Edit</a>
    <?php endif; ?>
  </div>
  <div class="card-bd">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="_csrf"        value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action"       value="<?= $editing ? 'edit' : 'add' ?>">
      <input type="hidden" name="service_id"   value="<?= $editing ? $editing['id'] : '' ?>">
      <input type="hidden" name="image_current" value="<?= e($editing['image'] ?? '') ?>">

      <div class="fg">
        <label>Service Title</label>
        <input class="fc" type="text" id="service-title" name="title" required value="<?= e($editing['title'] ?? '') ?>" placeholder="e.g. Acute Treatment Interventions">
      </div>

      <div class="form-row col2">
        <div class="fg">
          <label>Anchor ID (for nav links)</label>
          <input class="fc" type="text" id="service-anchor" name="anchor_id" required value="<?= e($editing['anchor_id'] ?? '') ?>" placeholder="acute">
          <div class="hint">Used in the Services dropdown menu. e.g. "acute" → links to #acute on homepage.</div>
        </div>
        <div class="fg">
          <label>Service Image</label>
          <?php if (!empty($editing['image'])): ?>
            <img src="../public/<?= e($editing['image']) ?>" class="img-current" alt="current" style="display:block;margin-bottom:0.4rem;"
                 onerror="this.src='https://placehold.co/80x54?text=img'">
          <?php endif; ?>
          <input class="fc" type="file" name="image" accept="image/*" data-preview="svc-preview">
          <img id="svc-preview" class="img-preview" style="display:none" src="" alt="">
        </div>
      </div>

      <div class="fg">
        <label>Description</label>
        <textarea class="fc" name="description" rows="3" placeholder="Short description of this service..."><?= e($editing['description'] ?? '') ?></textarea>
      </div>

      <button class="btn btn-primary" type="submit"><?= $editing ? 'Update Service' : 'Add Service' ?></button>
    </form>
  </div>
</div>

<!-- Services Table -->
<div class="card">
  <div class="card-hd">
    <span class="card-title">All Services</span>
    <span style="font-size:0.78rem;color:var(--muted);">Order determines homepage and dropdown menu sequence</span>
  </div>
  <div class="card-bd" style="padding:0;">
    <?php if (empty($services)): ?>
      <p style="padding:1.5rem;color:var(--muted);font-size:0.875rem;">No services yet.</p>
    <?php else: ?>
    <form method="POST" id="reorder-form">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="reorder">
    </form>
    <table class="tbl">
      <thead><tr><th>Img</th><th>Title</th><th>Anchor ID</th><th>Order</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($services as $i => $svc): ?>
        <tr>
          <td>
            <?php if ($svc['image']): ?>
              <img src="../public/<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" onerror="this.src='https://placehold.co/72x48?text=img'">
            <?php else: ?>
              <span style="color:var(--muted);font-size:0.78rem;">No image</span>
            <?php endif; ?>
          </td>
          <td style="font-weight:600;"><?= e($svc['title']) ?></td>
          <td><code style="font-size:0.8rem;background:#f3f4f6;padding:0.15rem 0.4rem;border-radius:4px;">#<?= e($svc['anchor_id']) ?></code></td>
          <td>
            <input type="number" name="order[<?= $svc['id'] ?>]" value="<?= (int)$svc['sort_order'] ?>"
                   form="reorder-form" style="width:55px;" class="fc">
          </td>
          <td class="actions">
            <a href="?edit=<?= $svc['id'] ?>" class="btn btn-ghost btn-xs">Edit</a>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete &quot;<?= e(addslashes($svc['title'])) ?>&quot;? This cannot be undone.')">
              <input type="hidden" name="_csrf"      value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action"     value="delete">
              <input type="hidden" name="service_id" value="<?= $svc['id'] ?>">
              <button class="btn btn-danger btn-xs" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div style="padding:1rem 1.5rem;border-top:1px solid var(--border);">
      <button class="btn btn-secondary btn-sm" form="reorder-form" type="submit">Save Order</button>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once '_footer.php'; ?>
