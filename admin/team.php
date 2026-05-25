<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Our Team';
$activePage = 'team';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';

    // ── Category actions ──
    if ($action === 'add_cat') {
        $name  = trim($_POST['cat_name'] ?? '');
        $order = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM team_categories')->fetchColumn();
        if ($name) $pdo->prepare('INSERT INTO team_categories (name,sort_order) VALUES (?,?)')->execute([$name,$order]);
        flash('success', 'Category added.');
    } elseif ($action === 'edit_cat') {
        $id   = (int)$_POST['cat_id'];
        $name = trim($_POST['cat_name'] ?? '');
        $ord  = (int)$_POST['cat_order'];
        if ($name) $pdo->prepare('UPDATE team_categories SET name=?,sort_order=? WHERE id=?')->execute([$name,$ord,$id]);
        flash('success', 'Category updated.');
    } elseif ($action === 'delete_cat') {
        $pdo->prepare('DELETE FROM team_categories WHERE id=?')->execute([(int)$_POST['cat_id']]);
        flash('success', 'Category and its members deleted.');
    }

    // ── Member actions ──
    elseif ($action === 'add_member' || $action === 'edit_member') {
        $catId = (int)$_POST['category_id'];
        $name  = trim($_POST['member_name'] ?? '');
        $title = trim($_POST['member_title'] ?? '');
        $imgC  = trim($_POST['image_current'] ?? '');

        $imgPath = $imgC;
        if (!empty($_FILES['member_image']['name'])) {
            $up = uploadImage($_FILES['member_image'], 'team');
            if (isset($up['error'])) { flash('error', $up['error']); header('Location: team.php'); exit; }
            $imgPath = $up['path'];
        }

        if ($action === 'add_member') {
            $order = (int)$pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM team_members WHERE category_id=?') ? 0 : 0;
            $st = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM team_members WHERE category_id=?');
            $st->execute([$catId]);
            $order = (int)$st->fetchColumn();
            $pdo->prepare('INSERT INTO team_members (category_id,name,title,image,sort_order) VALUES (?,?,?,?,?)')
                ->execute([$catId,$name,$title,$imgPath,$order]);
            flash('success', 'Member added.');
        } else {
            $mid = (int)$_POST['member_id'];
            $pdo->prepare('UPDATE team_members SET category_id=?,name=?,title=?,image=? WHERE id=?')
                ->execute([$catId,$name,$title,$imgPath,$mid]);
            flash('success', 'Member updated.');
        }
    } elseif ($action === 'delete_member') {
        $pdo->prepare('DELETE FROM team_members WHERE id=?')->execute([(int)$_POST['member_id']]);
        flash('success', 'Member deleted.');
    }

    header('Location: team.php'); exit;
}

$categories = $pdo->query('SELECT * FROM team_categories ORDER BY sort_order')->fetchAll();
$allMembers = $pdo->query('SELECT * FROM team_members ORDER BY sort_order')->fetchAll();

// Group members by category
$byCategory = [];
foreach ($allMembers as $m) $byCategory[$m['category_id']][] = $m;

require_once '_header.php';
?>

<!-- Add Category -->
<div class="card">
  <div class="card-hd"><span class="card-title">Add Category</span></div>
  <div class="card-bd">
    <form method="POST" style="display:flex;gap:0.75rem;align-items:flex-end;">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="add_cat">
      <div class="fg" style="margin:0;flex:1;">
        <label>Category Name</label>
        <input class="fc" type="text" name="cat_name" required placeholder="e.g. Consultant Psychiatrists">
      </div>
      <button class="btn btn-primary" type="submit">Add Category</button>
    </form>
  </div>
</div>

<!-- Categories & Members -->
<?php foreach ($categories as $cat): ?>
  <?php $members = $byCategory[$cat['id']] ?? []; ?>
  <div class="card">
    <div class="card-hd">
      <div style="display:flex;align-items:center;gap:0.75rem;">
        <span class="card-title"><?= e($cat['name']) ?></span>
        <span style="background:var(--brand);color:#fff;font-size:0.7rem;font-weight:700;padding:0.18rem 0.6rem;border-radius:50px;"><?= count($members) ?></span>
      </div>
      <div style="display:flex;gap:0.5rem;">
        <!-- Edit category name inline -->
        <form method="POST" style="display:flex;gap:0.4rem;align-items:center;">
          <input type="hidden" name="_csrf"     value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="action"    value="edit_cat">
          <input type="hidden" name="cat_id"    value="<?= $cat['id'] ?>">
          <input class="fc" type="text" name="cat_name"  value="<?= e($cat['name']) ?>" style="width:180px;">
          <input class="fc" type="number" name="cat_order" value="<?= (int)$cat['sort_order'] ?>" style="width:55px;" title="Sort order">
          <button class="btn btn-ghost btn-sm" type="submit">Rename</button>
        </form>
        <form method="POST" style="display:inline" onsubmit="return confirm('Delete category &quot;<?= e(addslashes($cat['name'])) ?>&quot; and all its members?')">
          <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="action" value="delete_cat">
          <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
          <button class="btn btn-danger btn-sm" type="submit">Delete</button>
        </form>
      </div>
    </div>
    <div class="card-bd" style="padding:0;">
      <!-- Members table -->
      <?php if (!empty($members)): ?>
      <table class="tbl">
        <thead><tr><th>Photo</th><th>Name</th><th>Title/Qualifications</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($members as $m): ?>
          <tr>
            <td>
              <?php if ($m['image']): ?>
                <img src="../public/<?= e($m['image']) ?>" alt="<?= e($m['name']) ?>" onerror="this.src='https://placehold.co/72x48?text=photo'">
              <?php else: ?>
                <span style="color:var(--muted);font-size:0.78rem;">No photo</span>
              <?php endif; ?>
            </td>
            <td style="font-weight:600;"><?= e($m['name']) ?></td>
            <td style="font-size:0.83rem;color:var(--muted);"><?= nl2br(e($m['title'])) ?></td>
            <td class="actions">
              <button class="btn btn-ghost btn-xs" onclick="openEditMember(<?= $m['id'] ?>,<?= $cat['id'] ?>,<?= json_encode($m['name']) ?>,<?= json_encode($m['title']) ?>,<?= json_encode($m['image']) ?>)">Edit</button>
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this member?')">
                <input type="hidden" name="_csrf"     value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action"    value="delete_member">
                <input type="hidden" name="member_id" value="<?= $m['id'] ?>">
                <button class="btn btn-danger btn-xs" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
      <!-- Add Member -->
      <details style="padding:1rem 1.25rem;border-top:1px solid var(--border);">
        <summary style="cursor:pointer;font-size:0.85rem;font-weight:600;color:var(--brand);">+ Add Member to <?= e($cat['name']) ?></summary>
        <form method="POST" enctype="multipart/form-data" style="margin-top:1rem;">
          <input type="hidden" name="_csrf"       value="<?= e(csrfToken()) ?>">
          <input type="hidden" name="action"      value="add_member">
          <input type="hidden" name="category_id" value="<?= $cat['id'] ?>">
          <div class="form-row col2">
            <div class="fg">
              <label>Full Name</label>
              <input class="fc" type="text" name="member_name" required placeholder="Dr. Jane Doe">
            </div>
            <div class="fg">
              <label>Photo</label>
              <input class="fc" type="file" name="member_image" accept="image/*" data-preview="new-prev-<?= $cat['id'] ?>">
              <img id="new-prev-<?= $cat['id'] ?>" class="img-preview" style="display:none" src="" alt="">
            </div>
          </div>
          <div class="fg">
            <label>Title / Qualifications (one line per line)</label>
            <textarea class="fc" name="member_title" rows="2" placeholder="Consultant Psychologist&#10;Msc Clinical Psychology"></textarea>
          </div>
          <button class="btn btn-primary btn-sm" type="submit">Add Member</button>
        </form>
      </details>
    </div>
  </div>
<?php endforeach; ?>

<!-- Edit Member Modal -->
<div class="modal-overlay" id="edit-member-modal">
  <div class="modal">
    <div class="modal-hd">
      <span class="modal-title">Edit Team Member</span>
      <button class="modal-close" onclick="closeModal('edit-member-modal')">&times;</button>
    </div>
    <form method="POST" enctype="multipart/form-data">
      <div class="modal-bd">
        <input type="hidden" name="_csrf"       value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action"      value="edit_member">
        <input type="hidden" name="member_id"   id="edit-member-id">
        <input type="hidden" name="image_current" id="edit-image-current">
        <div class="fg">
          <label>Category</label>
          <select class="fc" name="category_id" id="edit-category-id">
            <?php foreach ($categories as $cat): ?>
              <option value="<?= $cat['id'] ?>"><?= e($cat['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label>Full Name</label>
          <input class="fc" type="text" name="member_name" id="edit-member-name" required>
        </div>
        <div class="fg">
          <label>Title / Qualifications</label>
          <textarea class="fc" name="member_title" id="edit-member-title" rows="2"></textarea>
        </div>
        <div class="fg">
          <label>Photo (leave empty to keep current)</label>
          <div style="margin-bottom:0.4rem;">
            <img id="edit-current-photo" class="img-current" src="" alt="" onerror="this.style.display='none'" style="display:none;">
          </div>
          <input class="fc" type="file" name="member_image" accept="image/*" data-preview="edit-photo-prev">
          <img id="edit-photo-prev" class="img-preview" style="display:none" src="" alt="">
        </div>
      </div>
      <div class="modal-ft">
        <button class="btn btn-ghost" type="button" onclick="closeModal('edit-member-modal')">Cancel</button>
        <button class="btn btn-primary" type="submit">Save Member</button>
      </div>
    </form>
  </div>
</div>

<script>
function openEditMember(id, catId, name, title, image) {
  document.getElementById('edit-member-id').value    = id;
  document.getElementById('edit-category-id').value  = catId;
  document.getElementById('edit-member-name').value  = name;
  document.getElementById('edit-member-title').value = title;
  document.getElementById('edit-image-current').value = image || '';
  const photo = document.getElementById('edit-current-photo');
  if (image) {
    photo.src          = '../public/' + image;
    photo.style.display = 'block';
  } else {
    photo.style.display = 'none';
  }
  openModal('edit-member-modal');
}
</script>

<?php require_once '_footer.php'; ?>
