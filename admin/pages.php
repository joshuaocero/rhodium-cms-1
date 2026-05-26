<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Pages';
$activePage = 'pages';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $title = trim($_POST['title'] ?? '');
        $slug  = trim($_POST['slug']  ?? '');
        $slug  = preg_replace('/[^a-z0-9\-]/', '', strtolower(str_replace(' ', '-', $slug)));
        if ($title && $slug) {
            try {
                $pdo->prepare('INSERT INTO pages (slug,title,is_published) VALUES (?,?,1)')->execute([$slug,$title]);
                $newId = $pdo->lastInsertId();
                flash('success', 'Page created.');
                header('Location: page-edit.php?id=' . $newId); exit;
            } catch (PDOException $e) {
                flash('error', 'Slug "' . htmlspecialchars($slug) . '" already exists.');
            }
        } else {
            flash('error', 'Title and slug are required.');
        }
    } elseif ($action === 'delete') {
        $id = (int)$_POST['page_id'];
        $pdo->prepare('DELETE FROM pages WHERE id=?')->execute([$id]);
        flash('success', 'Page deleted.');
    } elseif ($action === 'toggle') {
        $id  = (int)$_POST['page_id'];
        $pub = (int)$_POST['is_published'];
        $pdo->prepare('UPDATE pages SET is_published=? WHERE id=?')->execute([$pub ? 0 : 1, $id]);
        flash('success', 'Page updated.');
    }
    header('Location: pages.php'); exit;
}

$pages = $pdo->query(
    'SELECT p.*, COUNT(pc.id) as comp_count
     FROM pages p
     LEFT JOIN page_components pc ON pc.page_id = p.id
     GROUP BY p.id ORDER BY p.created_at ASC'
)->fetchAll();

require_once '_header.php';
?>

<!-- Create Page -->
<div class="card">
  <div class="card-hd"><span class="card-title">Create New Page</span></div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action"  value="create">
      <div class="form-row col2">
        <div class="fg">
          <label>Page Title</label>
          <input class="fc" type="text" name="title" required placeholder="e.g. Services" id="new-title">
        </div>
        <div class="fg">
          <label>URL Slug</label>
          <input class="fc" type="text" name="slug" required placeholder="e.g. services" id="new-slug">
          <div class="hint">Will be accessible at <code>page.php?slug=…</code></div>
        </div>
      </div>
      <button class="btn btn-primary" type="submit">Create Page</button>
    </form>
  </div>
</div>

<!-- Pages Table -->
<div class="card">
  <div class="card-hd"><span class="card-title">All Pages (<?= count($pages) ?>)</span></div>
  <div class="card-bd" style="padding:0;">
    <table class="tbl">
      <thead><tr><th>Title</th><th>Slug</th><th>Components</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($pages as $pg): ?>
        <tr>
          <td style="font-weight:600;"><?= e($pg['title']) ?></td>
          <td><code style="font-size:.8rem;background:#f3f4f6;padding:.15rem .4rem;border-radius:4px;"><?= e($pg['slug']) ?></code></td>
          <td style="color:var(--muted);"><?= (int)$pg['comp_count'] ?> component<?= $pg['comp_count'] != 1 ? 's' : '' ?></td>
          <td>
            <form method="POST" style="display:inline;">
              <input type="hidden" name="_csrf"        value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action"       value="toggle">
              <input type="hidden" name="page_id"      value="<?= $pg['id'] ?>">
              <input type="hidden" name="is_published" value="<?= (int)$pg['is_published'] ?>">
              <button class="btn btn-xs <?= $pg['is_published'] ? 'btn-secondary' : 'btn-ghost' ?>" type="submit">
                <?= $pg['is_published'] ? 'Published' : 'Draft' ?>
              </button>
            </form>
          </td>
          <td class="actions">
            <a href="page-edit.php?id=<?= $pg['id'] ?>" class="btn btn-ghost btn-xs">Edit</a>
            <a href="../public/page.php?slug=<?= e($pg['slug']) ?>" target="_blank" class="btn btn-ghost btn-xs">View ↗</a>
            <form method="POST" style="display:inline;"
                  onsubmit="return confirm('Delete page &quot;<?= e(addslashes($pg['title'])) ?>&quot;? All its components will be removed.')">
              <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action"  value="delete">
              <input type="hidden" name="page_id" value="<?= $pg['id'] ?>">
              <button class="btn btn-danger btn-xs" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// Auto-slugify title input
const titleIn = document.getElementById('new-title');
const slugIn  = document.getElementById('new-slug');
let slugEdited = false;
slugIn.addEventListener('input', () => slugEdited = true);
titleIn.addEventListener('input', () => {
  if (slugEdited) return;
  slugIn.value = titleIn.value.toLowerCase().trim()
    .replace(/[^a-z0-9\s-]/g,'').replace(/\s+/g,'-').replace(/-+/g,'-');
});
</script>

<?php require_once '_footer.php'; ?>
