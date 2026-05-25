<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Flip Cards';
$activePage = 'flip-cards';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $order = (int)$pdo->query('SELECT COALESCE(MAX(sort_order),0)+1 FROM flip_cards')->fetchColumn();
        $pdo->prepare('INSERT INTO flip_cards (front_title,front_hint,front_icon_svg,back_title,back_content,back_content_type,sort_order) VALUES (?,?,?,?,?,?,?)')
            ->execute([
                trim($_POST['front_title']),
                trim($_POST['front_hint'] ?? 'Hover to learn more'),
                trim($_POST['front_icon_svg'] ?? ''),
                trim($_POST['back_title']),
                trim($_POST['back_content']),
                $_POST['back_content_type'] === 'list' ? 'list' : 'text',
                $order,
            ]);
        flash('success', 'Flip card added.');
    } elseif ($action === 'edit') {
        $id = (int)$_POST['card_id'];
        $pdo->prepare('UPDATE flip_cards SET front_title=?,front_hint=?,front_icon_svg=?,back_title=?,back_content=?,back_content_type=? WHERE id=?')
            ->execute([
                trim($_POST['front_title']),
                trim($_POST['front_hint'] ?? 'Hover to learn more'),
                trim($_POST['front_icon_svg'] ?? ''),
                trim($_POST['back_title']),
                trim($_POST['back_content']),
                $_POST['back_content_type'] === 'list' ? 'list' : 'text',
                $id,
            ]);
        flash('success', 'Flip card updated.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM flip_cards WHERE id=?')->execute([(int)$_POST['card_id']]);
        flash('success', 'Flip card deleted.');
    }
    header('Location: flip-cards.php'); exit;
}

$cards  = $pdo->query('SELECT * FROM flip_cards ORDER BY sort_order ASC')->fetchAll();
$editId = (int)($_GET['edit'] ?? 0);
$editing = null;
if ($editId) {
    $st = $pdo->prepare('SELECT * FROM flip_cards WHERE id=?');
    $st->execute([$editId]);
    $editing = $st->fetch();
}

require_once '_header.php';
?>

<p style="color:var(--muted);font-size:0.875rem;margin-bottom:1.25rem;">Flip cards appear on the About Us page showing Vision, Mission, and Values. Hover to see the back side.</p>

<!-- Add / Edit Form -->
<div class="card">
  <div class="card-hd">
    <span class="card-title"><?= $editing ? 'Edit Flip Card' : 'Add Flip Card' ?></span>
    <?php if ($editing): ?><a href="flip-cards.php" class="btn btn-ghost btn-sm">Cancel</a><?php endif; ?>
  </div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf"    value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action"   value="<?= $editing ? 'edit' : 'add' ?>">
      <input type="hidden" name="card_id"  value="<?= $editing ? $editing['id'] : '' ?>">

      <div class="form-row col2">
        <div class="fg">
          <label>Front Title</label>
          <input class="fc" type="text" name="front_title" required value="<?= e($editing['front_title'] ?? '') ?>" placeholder="Vision">
        </div>
        <div class="fg">
          <label>Front Hint (shown below title)</label>
          <input class="fc" type="text" name="front_hint" value="<?= e($editing['front_hint'] ?? 'Hover to learn more') ?>">
        </div>
      </div>

      <div class="fg">
        <label>Front Icon SVG (optional — paste SVG path/circle elements only)</label>
        <textarea class="fc" name="front_icon_svg" rows="3" placeholder="e.g. &lt;path d=&quot;M1 12s4-8 11-8...&quot;/&gt;&lt;circle cx=&quot;12&quot;...&gt;"><?= e($editing['front_icon_svg'] ?? '') ?></textarea>
        <div class="hint">Leave empty to show a default circle icon. Paste only the inner SVG elements (path/circle etc), not the &lt;svg&gt; wrapper.</div>
      </div>

      <div class="form-row col2">
        <div class="fg">
          <label>Back Title</label>
          <input class="fc" type="text" name="back_title" value="<?= e($editing['back_title'] ?? '') ?>" placeholder="Vision">
        </div>
        <div class="fg">
          <label>Back Content Type</label>
          <select class="fc" name="back_content_type">
            <option value="text" <?= ($editing['back_content_type'] ?? 'text') === 'text' ? 'selected' : '' ?>>Paragraph text</option>
            <option value="list" <?= ($editing['back_content_type'] ?? '') === 'list' ? 'selected' : '' ?>>Bullet list (one item per line)</option>
          </select>
        </div>
      </div>

      <div class="fg">
        <label>Back Content</label>
        <textarea class="fc" name="back_content" rows="4" placeholder="For 'list' type: one bullet per line&#10;For 'text' type: a paragraph"><?= e($editing['back_content'] ?? '') ?></textarea>
        <div class="hint">For list type, each line becomes a bullet point (✓ prefix added automatically).</div>
      </div>

      <button class="btn btn-primary" type="submit"><?= $editing ? 'Update Card' : 'Add Card' ?></button>
    </form>
  </div>
</div>

<!-- Existing Cards -->
<div class="card">
  <div class="card-hd"><span class="card-title">Current Flip Cards</span></div>
  <div class="card-bd" style="padding:0;">
    <?php if (empty($cards)): ?>
      <p style="padding:1.5rem;color:var(--muted);font-size:0.875rem;">No cards yet.</p>
    <?php else: ?>
    <table class="tbl">
      <thead><tr><th>#</th><th>Front Title</th><th>Back Type</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($cards as $i => $c): ?>
        <tr>
          <td style="color:var(--muted);"><?= $i+1 ?></td>
          <td style="font-weight:600;"><?= e($c['front_title']) ?></td>
          <td><span style="font-size:0.78rem;background:#f3f4f6;padding:0.15rem 0.5rem;border-radius:4px;"><?= $c['back_content_type'] ?></span></td>
          <td class="actions">
            <a href="?edit=<?= $c['id'] ?>" class="btn btn-ghost btn-xs">Edit</a>
            <form method="POST" style="display:inline" onsubmit="return confirm('Delete this flip card?')">
              <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action"  value="delete">
              <input type="hidden" name="card_id" value="<?= $c['id'] ?>">
              <button class="btn btn-danger btn-xs" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>
</div>

<?php require_once '_footer.php'; ?>
