<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Gallery';
$activePage = 'gallery';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        if (!empty($_FILES['image']['name'])) {
            $up = uploadImage($_FILES['image'], 'gallery');
            if (isset($up['error'])) { flash('error', $up['error']); header('Location: gallery.php'); exit; }
            $caption = trim($_POST['caption'] ?? '');
            $alt     = trim($_POST['alt_text'] ?? '');
            $order   = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM gallery_images')->fetchColumn();
            $pdo->prepare('INSERT INTO gallery_images (image_path,caption,alt_text,sort_order) VALUES (?,?,?,?)')
                ->execute([$up['path'],$caption,$alt,$order]);
            flash('success', 'Image added.');
        } else {
            flash('error', 'Please select an image file.');
        }
    } elseif ($action === 'edit') {
        $id      = (int)$_POST['img_id'];
        $caption = trim($_POST['caption'] ?? '');
        $alt     = trim($_POST['alt_text'] ?? '');
        $pdo->prepare('UPDATE gallery_images SET caption=?,alt_text=? WHERE id=?')->execute([$caption,$alt,$id]);
        flash('success', 'Image updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM gallery_images WHERE id=?')->execute([(int)$_POST['img_id']]);
        flash('success', 'Image deleted.');
    } elseif ($action === 'reorder') {
        foreach (($_POST['order'] ?? []) as $sid => $ord) {
            $pdo->prepare('UPDATE gallery_images SET sort_order=? WHERE id=?')->execute([(int)$ord,(int)$sid]);
        }
        flash('success', 'Order saved.');
    }
    header('Location: gallery.php'); exit;
}

$images = $pdo->query('SELECT * FROM gallery_images ORDER BY sort_order ASC')->fetchAll();
require_once '_header.php';
?>

<!-- Upload new image -->
<div class="card">
  <div class="card-hd"><span class="card-title">Upload New Photo</span></div>
  <div class="card-bd">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="add">
      <div class="form-row col2">
        <div class="fg">
          <label>Image File</label>
          <input class="fc" type="file" name="image" required accept="image/*" data-preview="new-gall-prev">
          <img id="new-gall-prev" class="img-preview" style="display:none" src="" alt="">
        </div>
        <div class="fg">
          <label>Alt Text</label>
          <input class="fc" type="text" name="alt_text" placeholder="Describe the image for accessibility">
        </div>
      </div>
      <div class="fg">
        <label>Caption (shown on slideshow)</label>
        <input class="fc" type="text" name="caption" placeholder="Join our wellness program">
      </div>
      <button class="btn btn-primary btn-sm" type="submit">Upload Photo</button>
    </form>
  </div>
</div>

<!-- Gallery images table -->
<div class="card">
  <div class="card-hd">
    <span class="card-title">Gallery Photos (<?= count($images) ?>)</span>
    <span style="font-size:0.78rem;color:var(--muted);">Order = slideshow sequence</span>
  </div>
  <div class="card-bd" style="padding:0;">
    <?php if (empty($images)): ?>
      <p style="padding:1.5rem;color:var(--muted);font-size:0.875rem;">No photos yet.</p>
    <?php else: ?>
    <form method="POST" id="reorder-gall">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="reorder">
    </form>
    <table class="tbl">
      <thead><tr><th>Preview</th><th>Caption</th><th>Alt Text</th><th>Order</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($images as $img): ?>
        <tr>
          <td>
            <img src="../public/<?= e($img['image_path']) ?>" alt="<?= e($img['alt_text']) ?>"
                 onerror="this.src='https://placehold.co/72x48?text=img'">
          </td>
          <td><?= e($img['caption']) ?></td>
          <td style="color:var(--muted);font-size:0.83rem;"><?= e($img['alt_text']) ?></td>
          <td>
            <input type="number" name="order[<?= $img['id'] ?>]" value="<?= (int)$img['sort_order'] ?>"
                   form="reorder-gall" class="fc" style="width:55px;">
          </td>
          <td class="actions">
            <button class="btn btn-ghost btn-xs"
              onclick="openEditGallery(<?= $img['id'] ?>,<?= json_encode($img['caption']) ?>,<?= json_encode($img['alt_text']) ?>)">Edit</button>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete this photo?')">
              <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="img_id" value="<?= $img['id'] ?>">
              <button class="btn btn-danger btn-xs" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div style="padding:1rem 1.5rem;border-top:1px solid var(--border);">
      <button class="btn btn-secondary btn-sm" form="reorder-gall" type="submit">Save Order</button>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal-overlay" id="edit-gall-modal">
  <div class="modal">
    <div class="modal-hd">
      <span class="modal-title">Edit Photo</span>
      <button class="modal-close" onclick="closeModal('edit-gall-modal')">&times;</button>
    </div>
    <form method="POST">
      <div class="modal-bd">
        <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="img_id" id="edit-gall-id">
        <div class="fg">
          <label>Caption</label>
          <input class="fc" type="text" name="caption" id="edit-gall-caption">
        </div>
        <div class="fg">
          <label>Alt Text</label>
          <input class="fc" type="text" name="alt_text" id="edit-gall-alt">
        </div>
      </div>
      <div class="modal-ft">
        <button class="btn btn-ghost" type="button" onclick="closeModal('edit-gall-modal')">Cancel</button>
        <button class="btn btn-primary" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditGallery(id, caption, alt) {
  document.getElementById('edit-gall-id').value      = id;
  document.getElementById('edit-gall-caption').value = caption;
  document.getElementById('edit-gall-alt').value     = alt;
  openModal('edit-gall-modal');
}
</script>

<?php require_once '_footer.php'; ?>
