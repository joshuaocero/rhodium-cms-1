<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$navId = (int) ($_GET['id'] ?? 0);
if (!$navId) { header('Location: nav.php'); exit; }

$st = $pdo->prepare('SELECT * FROM nav_items WHERE id=?');
$st->execute([$navId]);
$navItem = $st->fetch();
if (!$navItem) { header('Location: nav.php'); exit; }

$pageTitle  = 'Subitems — ' . $navItem['label'];
$activePage = 'nav';

// ── POST handlers ─────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf($_POST['csrf'] ?? '');
    $act = $_POST['action'] ?? '';

    if ($act === 'add') {
        $label = trim($_POST['label'] ?? '');
        $url   = trim($_POST['url']   ?? '#');
        if ($label) {
            $maxOrder = (int) $pdo->prepare('SELECT COALESCE(MAX(sort_order),0) FROM nav_subitems WHERE nav_item_id=?')
                                   ->execute([$navId]) ? $pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM nav_subitems WHERE nav_item_id=$navId")->fetchColumn() : 0;
            $pdo->prepare('INSERT INTO nav_subitems (nav_item_id, label, url, sort_order) VALUES (?,?,?,?)')
                ->execute([$navId, $label, $url, $maxOrder + 10]);
            flash('ok', 'Subitem added.');
        }

    } elseif ($act === 'edit') {
        $id    = (int) $_POST['id'];
        $label = trim($_POST['label'] ?? '');
        $url   = trim($_POST['url']   ?? '#');
        if ($id && $label) {
            $pdo->prepare('UPDATE nav_subitems SET label=?, url=?, active=? WHERE id=? AND nav_item_id=?')
                ->execute([$label, $url, isset($_POST['active']) ? 1 : 0, $id, $navId]);
            flash('ok', 'Subitem updated.');
        }

    } elseif ($act === 'reorder') {
        $ids    = $_POST['ids']    ?? [];
        $orders = $_POST['orders'] ?? [];
        $st = $pdo->prepare('UPDATE nav_subitems SET sort_order=? WHERE id=? AND nav_item_id=?');
        foreach ($ids as $i => $id) {
            $st->execute([(int)($orders[$i] ?? 0), (int)$id, $navId]);
        }
        flash('ok', 'Order saved.');

    } elseif ($act === 'delete') {
        $id = (int) $_POST['id'];
        if ($id) {
            $pdo->prepare('DELETE FROM nav_subitems WHERE id=? AND nav_item_id=?')->execute([$id, $navId]);
            flash('ok', 'Subitem removed.');
        }
    }

    header("Location: nav-subitems.php?id=$navId");
    exit;
}

// ── Fetch subitems ────────────────────────────────────────────────────────────
$st = $pdo->prepare('SELECT * FROM nav_subitems WHERE nav_item_id=? ORDER BY sort_order ASC');
$st->execute([$navId]);
$subitems = $st->fetchAll();

$csrf = csrfToken();
require_once '_header.php';
?>

<div style="margin-bottom:1rem">
  <a href="nav.php" style="color:var(--brand);font-size:0.88rem;text-decoration:none">← Back to Navigation</a>
</div>

<!-- ── Add Subitem ────────────────────────────────────────────────────────── -->
<div class="card" style="margin-bottom:1.75rem">
  <div class="card-hd"><span class="card-title">Add Subitem to "<?= e($navItem['label']) ?>"</span></div>
  <div class="card-bd">
    <form method="post" style="display:flex;flex-wrap:wrap;gap:0.9rem;align-items:flex-end">
      <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="add">

      <div class="fg" style="flex:1;min-width:160px">
        <label>Label</label>
        <input type="text" name="label" required placeholder="e.g. Mental Health">
      </div>

      <div class="fg" style="flex:2;min-width:220px">
        <label>URL</label>
        <input type="text" name="url" placeholder="#section-id or /page.php or https://…" value="#">
        <small style="color:var(--muted);margin-top:0.3rem;display:block">
          Use <code>#anchor-id</code> to link to a section on the homepage. On other pages this automatically becomes <code>index.php#anchor-id</code>.
        </small>
      </div>

      <button type="submit" class="btn">Add Subitem</button>
    </form>
  </div>
</div>

<!-- ── Subitem List ───────────────────────────────────────────────────────── -->
<div class="card">
  <div class="card-hd">
    <span class="card-title">Current Subitems</span>
    <?php if ($navItem['type'] === 'services_dropdown'): ?>
      <span style="font-size:0.8rem;color:var(--muted)">These replace the auto-generated services list in the dropdown</span>
    <?php endif; ?>
  </div>
  <?php if (empty($subitems)): ?>
    <div class="card-bd" style="color:var(--muted);text-align:center;padding:3rem">No subitems yet. Add one above.</div>
  <?php else: ?>
  <div class="card-bd" style="padding:0">
    <form method="post">
      <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="reorder">
      <table class="tbl">
        <thead><tr>
          <th style="width:80px">Order</th>
          <th>Label</th>
          <th>URL</th>
          <th>Active</th>
          <th style="width:120px"></th>
        </tr></thead>
        <tbody>
        <?php foreach ($subitems as $sub): ?>
        <tr>
          <td>
            <input type="hidden" name="ids[]"    value="<?= $sub['id'] ?>">
            <input type="number" name="orders[]" value="<?= $sub['sort_order'] ?>"
                   style="width:60px;padding:0.3rem;border:1px solid #ddd;border-radius:6px;text-align:center">
          </td>
          <td><strong><?= e($sub['label']) ?></strong></td>
          <td><code style="font-size:0.82rem;color:#555"><?= e($sub['url']) ?></code></td>
          <td><?= $sub['active'] ? '<span class="badge badge-green">Yes</span>' : '<span class="badge">No</span>' ?></td>
          <td style="display:flex;gap:0.4rem;justify-content:flex-end;padding:0.75rem 1rem">
            <button type="button" class="btn btn-sm"
                    onclick="openEditSub(<?= htmlspecialchars(json_encode($sub), ENT_QUOTES) ?>)">Edit</button>
            <form method="post" style="display:inline" onsubmit="return confirmDelete(this,'Remove this subitem?')">
              <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id"     value="<?= $sub['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Remove</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div style="padding:1rem 1.25rem;border-top:1px solid #f0f0f0">
        <button type="submit" class="btn">Save Order</button>
      </div>
    </form>
  </div>
  <?php endif; ?>
</div>

<!-- ── Edit Modal ─────────────────────────────────────────────────────────── -->
<div class="modal-overlay" id="editSubModal">
  <div class="modal" style="max-width:440px">
    <div class="modal-hd">
      <span class="modal-title">Edit Subitem</span>
      <button class="modal-close" onclick="closeModal('editSubModal')">&times;</button>
    </div>
    <div class="modal-bd">
      <form method="post">
        <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id"     id="editSubId">

        <div class="fg">
          <label>Label</label>
          <input type="text" name="label" id="editSubLabel" required>
        </div>
        <div class="fg">
          <label>URL</label>
          <input type="text" name="url" id="editSubUrl">
          <small style="color:var(--muted);margin-top:0.3rem;display:block">
            Use <code>#anchor</code> to link to homepage sections.
          </small>
        </div>
        <div class="fg">
          <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
            <input type="checkbox" name="active" id="editSubActive"> Show in menu
          </label>
        </div>

        <div style="display:flex;gap:0.75rem;justify-content:flex-end;margin-top:1.25rem">
          <button type="button" class="btn btn-ghost" onclick="closeModal('editSubModal')">Cancel</button>
          <button type="submit" class="btn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function openEditSub(sub) {
  document.getElementById('editSubId').value       = sub.id;
  document.getElementById('editSubLabel').value    = sub.label;
  document.getElementById('editSubUrl').value      = sub.url;
  document.getElementById('editSubActive').checked = sub.active == 1;
  openModal('editSubModal');
}
</script>

<?php require_once '_footer.php'; ?>
