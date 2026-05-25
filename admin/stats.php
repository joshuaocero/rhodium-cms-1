<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Stats Strip';
$activePage = 'stats';

// Add
if (isset($_POST['action']) && $_POST['action'] === 'add' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $value = trim($_POST['value'] ?? '');
    $label = trim($_POST['label'] ?? '');
    if ($value && $label) {
        $order = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM stats')->fetchColumn();
        $pdo->prepare('INSERT INTO stats (value, label, sort_order) VALUES (?,?,?)')->execute([$value, $label, $order]);
        flash('success', 'Stat added.');
    }
    header('Location: stats.php'); exit;
}

// Update
if (isset($_POST['action']) && $_POST['action'] === 'update' && verifyCsrf($_POST['_csrf'] ?? '')) {
    foreach (($_POST['stats'] ?? []) as $id => $row) {
        $pdo->prepare('UPDATE stats SET value=?, label=?, sort_order=? WHERE id=?')
            ->execute([trim($row['value']), trim($row['label']), (int)$row['sort_order'], (int)$id]);
    }
    flash('success', 'Stats saved.');
    header('Location: stats.php'); exit;
}

// Delete
if (isset($_POST['action']) && $_POST['action'] === 'delete' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $pdo->prepare('DELETE FROM stats WHERE id=?')->execute([(int)$_POST['stat_id']]);
    flash('success', 'Stat deleted.');
    header('Location: stats.php'); exit;
}

$stats = $pdo->query('SELECT * FROM stats ORDER BY sort_order ASC')->fetchAll();
require_once '_header.php';
?>

<div class="card" style="margin-bottom:1.5rem;">
  <div class="card-hd"><span class="card-title">Add New Stat</span></div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action"  value="add">
      <div class="form-row col2">
        <div class="fg">
          <label>Value (e.g. 10+)</label>
          <input class="fc" type="text" name="value" required placeholder="10+">
        </div>
        <div class="fg">
          <label>Label (e.g. Specialists)</label>
          <input class="fc" type="text" name="label" required placeholder="Specialists">
        </div>
      </div>
      <button class="btn btn-primary btn-sm" type="submit">Add Stat</button>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-hd"><span class="card-title">Current Stats</span><span style="font-size:0.78rem;color:var(--muted);">Shows in a 4-column strip below the hero</span></div>
  <div class="card-bd">
    <?php if (empty($stats)): ?>
      <p style="color:var(--muted);font-size:0.875rem;">No stats yet.</p>
    <?php else: ?>
    <form method="POST">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="update">
      <table class="tbl">
        <thead><tr><th>#</th><th>Value</th><th>Label</th><th>Order</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($stats as $i => $s): ?>
          <tr>
            <td style="color:var(--muted);font-size:0.8rem;"><?= $i+1 ?></td>
            <td><input class="fc" type="text" name="stats[<?= $s['id'] ?>][value]" value="<?= e($s['value']) ?>" required style="width:90px;"></td>
            <td><input class="fc" type="text" name="stats[<?= $s['id'] ?>][label]" value="<?= e($s['label']) ?>" required style="width:160px;"></td>
            <td><input class="fc" type="number" name="stats[<?= $s['id'] ?>][sort_order]" value="<?= (int)$s['sort_order'] ?>" style="width:65px;"></td>
            <td>
              <form method="POST" style="display:inline" onsubmit="return confirm('Delete this stat?')">
                <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action"  value="delete">
                <input type="hidden" name="stat_id" value="<?= $s['id'] ?>">
                <button class="btn btn-danger btn-xs" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <div style="margin-top:1rem;">
        <button class="btn btn-primary btn-sm" type="submit">Save All Stats</button>
      </div>
    </form>
    <?php endif; ?>
  </div>
</div>

<?php require_once '_footer.php'; ?>
