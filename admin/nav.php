<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Navigation Menu';
$activePage = 'nav';

// ── POST handlers ────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf($_POST['csrf'] ?? '');
    $act = $_POST['action'] ?? '';

    if ($act === 'add') {
        $label = trim($_POST['label'] ?? '');
        $type  = $_POST['type'] ?? 'page';
        $pslug = trim($_POST['page_slug'] ?? '');
        $url   = trim($_POST['url'] ?? '');
        if ($label) {
            $st = $pdo->prepare('INSERT INTO nav_items (label, type, page_slug, url, sort_order)
                                 VALUES (?, ?, ?, ?, (SELECT COALESCE(MAX(sort_order),0)+10 FROM nav_items n2))');
            $st->execute([
                $label,
                $type,
                $type === 'page' ? ($pslug ?: null) : null,
                in_array($type, ['anchor','external']) ? ($url ?: null) : null,
            ]);
            flash('ok', 'Nav item added.');
        }

    } elseif ($act === 'edit') {
        $id    = (int) $_POST['id'];
        $label = trim($_POST['label'] ?? '');
        $type  = $_POST['type'] ?? 'page';
        $pslug = trim($_POST['page_slug'] ?? '');
        $url   = trim($_POST['url'] ?? '');
        if ($id && $label) {
            $st = $pdo->prepare('UPDATE nav_items SET label=?, type=?, page_slug=?, url=?, active=? WHERE id=?');
            $st->execute([
                $label,
                $type,
                $type === 'page' ? ($pslug ?: null) : null,
                in_array($type, ['anchor','external']) ? ($url ?: null) : null,
                isset($_POST['active']) ? 1 : 0,
                $id,
            ]);
            flash('ok', 'Nav item updated.');
        }

    } elseif ($act === 'reorder') {
        $ids    = $_POST['ids'] ?? [];
        $orders = $_POST['orders'] ?? [];
        $st = $pdo->prepare('UPDATE nav_items SET sort_order=? WHERE id=?');
        foreach ($ids as $i => $id) {
            $st->execute([(int)($orders[$i] ?? 0), (int)$id]);
        }
        flash('ok', 'Order saved.');

    } elseif ($act === 'delete') {
        $id = (int) $_POST['id'];
        if ($id) {
            $pdo->prepare('DELETE FROM nav_items WHERE id=?')->execute([$id]);
            flash('ok', 'Item removed.');
        }
    }

    header('Location: nav.php');
    exit;
}

// ── Fetch data ────────────────────────────────────────────────────────────────
$items = $pdo->query('SELECT * FROM nav_items ORDER BY sort_order ASC')->fetchAll();
$pages = $pdo->query('SELECT slug, title FROM pages ORDER BY title ASC')->fetchAll();

// Subitem counts per nav item
$subCounts = [];
try {
    $rows = $pdo->query('SELECT nav_item_id, COUNT(*) as cnt FROM nav_subitems GROUP BY nav_item_id')->fetchAll();
    foreach ($rows as $r) $subCounts[$r['nav_item_id']] = (int)$r['cnt'];
} catch (Exception $e) { /* table not yet created */ }

$csrf = csrfToken();
require_once '_header.php';
?>

<!-- ── Add Item ──────────────────────────────────────────────────────────── -->
<div class="card" style="margin-bottom:1.75rem">
  <div class="card-hd"><span class="card-title">Add Nav Item</span></div>
  <div class="card-bd">
    <form method="post" style="display:flex;flex-wrap:wrap;gap:0.9rem;align-items:flex-end">
      <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="add">

      <div class="fg" style="flex:1;min-width:150px">
        <label>Label</label>
        <input type="text" name="label" required placeholder="e.g. Blog">
      </div>

      <div class="fg" style="flex:1;min-width:160px">
        <label>Type</label>
        <select name="type" id="addType" onchange="toggleAddFields(this.value)">
          <option value="page">Page</option>
          <option value="services_dropdown">Services dropdown</option>
          <option value="anchor">Anchor (#id)</option>
          <option value="external">External URL</option>
        </select>
      </div>

      <div class="fg" id="addPageField" style="flex:1;min-width:160px">
        <label>Page</label>
        <select name="page_slug">
          <option value="">— choose page —</option>
          <?php foreach ($pages as $p): ?>
            <option value="<?= e($p['slug']) ?>"><?= e($p['title']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="fg" id="addUrlField" style="flex:1;min-width:160px;display:none">
        <label>URL / Anchor</label>
        <input type="text" name="url" placeholder="#footer or https://…">
      </div>

      <button type="submit" class="btn">Add Item</button>
    </form>
  </div>
</div>

<!-- ── Current Menu ──────────────────────────────────────────────────────── -->
<div class="card">
  <div class="card-hd">
    <span class="card-title">Current Menu</span>
    <span style="font-size:0.8rem;color:var(--muted)">Drag the order inputs to resequence, then Save Order</span>
  </div>
  <div class="card-bd" style="padding:0">
    <form method="post">
      <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
      <input type="hidden" name="action" value="reorder">
      <table class="tbl">
        <thead><tr>
          <th style="width:80px">Order</th>
          <th>Label</th>
          <th>Type</th>
          <th>Target</th>
          <th>Active</th>
          <th style="width:130px"></th>
        </tr></thead>
        <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td>
              <input type="hidden" name="ids[]" value="<?= $item['id'] ?>">
              <input type="number" name="orders[]" value="<?= $item['sort_order'] ?>"
                     style="width:60px;padding:0.3rem;border:1px solid #ddd;border-radius:6px;text-align:center">
            </td>
            <td><strong><?= e($item['label']) ?></strong></td>
            <td>
              <span class="badge <?= $item['type'] === 'services_dropdown' ? 'badge-green' : 'badge-blue' ?>">
                <?= e($item['type']) ?>
              </span>
            </td>
            <td style="color:#888;font-size:0.85rem">
              <?php if ($item['type'] === 'page'): ?>
                /<?= e($item['page_slug'] ?? '—') ?>
              <?php elseif ($item['type'] === 'services_dropdown'): ?>
                <em>auto</em>
              <?php else: ?>
                <?= e($item['url'] ?? '—') ?>
              <?php endif; ?>
            </td>
            <td><?= $item['active'] ? '<span class="badge badge-green">Yes</span>' : '<span class="badge">No</span>' ?></td>
            <td style="display:flex;gap:0.4rem;justify-content:flex-end;flex-wrap:wrap;padding:0.75rem 1rem">
              <a href="nav-subitems.php?id=<?= $item['id'] ?>" class="btn btn-sm btn-ghost">
                Subitems <?php $sc = $subCounts[$item['id']] ?? 0; if ($sc): ?><span class="badge badge-green" style="margin-left:3px"><?= $sc ?></span><?php endif; ?>
              </a>
              <button type="button" class="btn btn-sm" onclick="openEditNav(<?= htmlspecialchars(json_encode($item), ENT_QUOTES) ?>)">Edit</button>
              <form method="post" style="display:inline" onsubmit="return confirmDelete(this,'Remove this nav item?')">
                <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id"     value="<?= $item['id'] ?>">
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
</div>

<!-- ── Edit Modal ────────────────────────────────────────────────────────── -->
<div class="modal-overlay" id="editNavModal">
  <div class="modal" style="max-width:460px">
    <div class="modal-hd">
      <span class="modal-title">Edit Nav Item</span>
      <button class="modal-close" onclick="closeModal('editNavModal')">&times;</button>
    </div>
    <div class="modal-bd">
      <form method="post">
        <input type="hidden" name="csrf"   value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id"     id="editId">

        <div class="fg">
          <label>Label</label>
          <input type="text" name="label" id="editLabel" required>
        </div>

        <div class="fg">
          <label>Type</label>
          <select name="type" id="editType" onchange="toggleEditFields(this.value)">
            <option value="page">Page</option>
            <option value="services_dropdown">Services dropdown</option>
            <option value="anchor">Anchor (#id)</option>
            <option value="external">External URL</option>
          </select>
        </div>

        <div class="fg" id="editPageField">
          <label>Page</label>
          <select name="page_slug" id="editPageSlug">
            <option value="">— choose page —</option>
            <?php foreach ($pages as $p): ?>
              <option value="<?= e($p['slug']) ?>"><?= e($p['title']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="fg" id="editUrlField" style="display:none">
          <label>URL / Anchor</label>
          <input type="text" name="url" id="editUrl" placeholder="#footer or https://…">
        </div>

        <div class="fg">
          <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer">
            <input type="checkbox" name="active" id="editActive"> Show in menu
          </label>
        </div>

        <div style="display:flex;gap:0.75rem;justify-content:flex-end;margin-top:1.25rem">
          <button type="button" class="btn btn-ghost" onclick="closeModal('editNavModal')">Cancel</button>
          <button type="submit" class="btn">Save Changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function toggleAddFields(type) {
  document.getElementById('addPageField').style.display = type === 'page' ? '' : 'none';
  document.getElementById('addUrlField').style.display  = (type === 'anchor' || type === 'external') ? '' : 'none';
}

function toggleEditFields(type) {
  document.getElementById('editPageField').style.display = type === 'page' ? '' : 'none';
  document.getElementById('editUrlField').style.display  = (type === 'anchor' || type === 'external') ? '' : 'none';
}

function openEditNav(item) {
  document.getElementById('editId').value    = item.id;
  document.getElementById('editLabel').value = item.label;
  document.getElementById('editType').value  = item.type;
  document.getElementById('editUrl').value   = item.url || '';
  document.getElementById('editActive').checked = item.active == 1;

  const slugSel = document.getElementById('editPageSlug');
  for (let opt of slugSel.options) opt.selected = (opt.value === item.page_slug);

  toggleEditFields(item.type);
  openModal('editNavModal');
}
</script>

<?php require_once '_footer.php'; ?>
