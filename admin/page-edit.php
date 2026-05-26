<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: pages.php'); exit; }

$pg = $pdo->prepare('SELECT * FROM pages WHERE id=?');
$pg->execute([$id]);
$page = $pg->fetch();
if (!$page) { header('Location: pages.php'); exit; }

$pageTitle  = 'Edit: ' . $page['title'];
$activePage = 'pages';

$COMPONENT_LABELS = [
    'hero'             => 'Hero Banner',
    'stats_strip'      => 'Stats Strip',
    'services_grid'    => 'Services Grid',
    'page_hero'        => 'Page Hero (inner banner)',
    'about_content'    => 'About Us Content',
    'flip_cards'       => 'Flip Cards (Vision/Mission/Values)',
    'team_display'     => 'Team Display',
    'gallery_slideshow'=> 'Gallery Slideshow',
    'custom_html'      => 'Custom HTML Block',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verifyCsrf($_POST['_csrf'] ?? '')) {
    $action = $_POST['action'] ?? '';

    // Update page title/slug
    if ($action === 'update_page') {
        $title = trim($_POST['title'] ?? '');
        $slug  = preg_replace('/[^a-z0-9\-]/', '', strtolower(trim($_POST['slug'] ?? '')));
        if ($title && $slug) {
            try {
                $pdo->prepare('UPDATE pages SET title=?,slug=? WHERE id=?')->execute([$title,$slug,$id]);
                flash('success','Page info updated.');
            } catch (PDOException $e) {
                flash('error','Slug already in use.');
            }
        }
    }

    // Add component
    elseif ($action === 'add_component') {
        $type   = $_POST['component_type'] ?? '';
        $order  = (int)$pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM page_components WHERE page_id=?')
                       ->execute([$id]) ? 0 : 0;
        $st = $pdo->prepare('SELECT COALESCE(MAX(sort_order),0)+1 FROM page_components WHERE page_id=?');
        $st->execute([$id]);
        $order = (int)$st->fetchColumn();

        $config = null;
        if ($type === 'page_hero') {
            $config = json_encode(['heading'=>'','breadcrumb_label'=>'','background_image'=>'']);
        } elseif ($type === 'custom_html') {
            $config = json_encode(['html_content'=>'']);
        }
        if (array_key_exists($type, $COMPONENT_LABELS)) {
            $pdo->prepare('INSERT INTO page_components (page_id,component_type,config,sort_order) VALUES (?,?,?,?)')
                ->execute([$id,$type,$config,$order]);
            flash('success', 'Component "' . $COMPONENT_LABELS[$type] . '" added.');
        }
    }

    // Save component config
    elseif ($action === 'save_config') {
        $cid  = (int)$_POST['comp_id'];
        $type = $_POST['comp_type'] ?? '';
        $cfg  = [];
        if ($type === 'page_hero') {
            $cfg = [
                'heading'          => trim($_POST['cfg_heading']   ?? ''),
                'breadcrumb_label' => trim($_POST['cfg_breadcrumb']?? ''),
                'background_image' => trim($_POST['cfg_bg_current']?? ''),
            ];
            if (!empty($_FILES['cfg_bg_image']['name'])) {
                $up = uploadImage($_FILES['cfg_bg_image'], 'page-heroes');
                if (isset($up['error'])) { flash('error', $up['error']); header('Location: page-edit.php?id='.$id); exit; }
                $cfg['background_image'] = $up['path'];
            }
        } elseif ($type === 'custom_html') {
            $cfg = ['html_content' => $_POST['cfg_html'] ?? ''];
        }
        $pdo->prepare('UPDATE page_components SET config=? WHERE id=? AND page_id=?')
            ->execute([empty($cfg) ? null : json_encode($cfg), $cid, $id]);
        flash('success','Component saved.');
    }

    // Reorder
    elseif ($action === 'reorder') {
        foreach (($_POST['order'] ?? []) as $cid => $ord) {
            $pdo->prepare('UPDATE page_components SET sort_order=? WHERE id=? AND page_id=?')
                ->execute([(int)$ord,(int)$cid,$id]);
        }
        flash('success','Order saved.');
    }

    // Delete component
    elseif ($action === 'delete_component') {
        $pdo->prepare('DELETE FROM page_components WHERE id=? AND page_id=?')->execute([(int)$_POST['comp_id'],$id]);
        flash('success','Component removed.');
    }

    header('Location: page-edit.php?id='.$id); exit;
}

$components = $pdo->prepare('SELECT * FROM page_components WHERE page_id=? ORDER BY sort_order');
$components->execute([$id]);
$components = $components->fetchAll();

require_once '_header.php';
?>

<a href="pages.php" style="display:inline-flex;align-items:center;gap:.35rem;color:var(--muted);text-decoration:none;font-size:.85rem;margin-bottom:1.25rem;">
  ← Back to Pages
</a>

<!-- Page Settings -->
<div class="card">
  <div class="card-hd"><span class="card-title">Page Settings</span></div>
  <div class="card-bd">
    <form method="POST">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="update_page">
      <div class="form-row col2">
        <div class="fg">
          <label>Page Title</label>
          <input class="fc" type="text" name="title" value="<?= e($page['title']) ?>" required>
        </div>
        <div class="fg">
          <label>Slug</label>
          <input class="fc" type="text" name="slug" value="<?= e($page['slug']) ?>" required>
          <div class="hint">URL: <code>page.php?slug=<?= e($page['slug']) ?></code></div>
        </div>
      </div>
      <div style="display:flex;gap:.75rem;align-items:center;">
        <button class="btn btn-primary btn-sm" type="submit">Save Settings</button>
        <a href="../public/page.php?slug=<?= e($page['slug']) ?>" target="_blank" class="btn btn-ghost btn-sm">View Page ↗</a>
      </div>
    </form>
  </div>
</div>

<!-- Add Component -->
<div class="card">
  <div class="card-hd"><span class="card-title">Add Component</span></div>
  <div class="card-bd">
    <form method="POST" style="display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap;">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="add_component">
      <div class="fg" style="margin:0;flex:1;min-width:220px;">
        <label>Component Type</label>
        <select class="fc" name="component_type">
          <?php foreach ($COMPONENT_LABELS as $type => $label): ?>
            <option value="<?= e($type) ?>"><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn btn-primary" type="submit">Add</button>
    </form>
    <div class="hint" style="margin-top:.75rem;">
      Components with no config (Stats Strip, Services Grid, Flip Cards, Team Display, Gallery) use global data managed from their respective admin sections.
    </div>
  </div>
</div>

<!-- Components List -->
<div class="card">
  <div class="card-hd">
    <span class="card-title">Components on this Page</span>
    <span style="font-size:.78rem;color:var(--muted);">Rendered top to bottom in order shown</span>
  </div>
  <div class="card-bd" style="padding:0;">
    <?php if (empty($components)): ?>
      <p style="padding:1.5rem;color:var(--muted);font-size:.875rem;">No components yet — add one above.</p>
    <?php else: ?>
    <form method="POST" id="reorder-form">
      <input type="hidden" name="_csrf"  value="<?= e(csrfToken()) ?>">
      <input type="hidden" name="action" value="reorder">
    </form>
    <table class="tbl">
      <thead><tr><th style="width:46px;">Order</th><th>Component</th><th>Config</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($components as $i => $comp):
        $cfg = $comp['config'] ? json_decode($comp['config'], true) : [];
      ?>
        <tr>
          <td>
            <input type="number" name="order[<?= $comp['id'] ?>]"
                   value="<?= (int)$comp['sort_order'] ?>"
                   form="reorder-form" class="fc" style="width:55px;">
          </td>
          <td style="font-weight:600;"><?= e($COMPONENT_LABELS[$comp['component_type']] ?? $comp['component_type']) ?></td>
          <td style="font-size:.82rem;color:var(--muted);">
            <?php if ($comp['component_type'] === 'page_hero'): ?>
              Heading: <?= e($cfg['heading'] ?? '—') ?> |
              BG: <?= $cfg['background_image'] ? basename($cfg['background_image']) : '—' ?>
            <?php elseif ($comp['component_type'] === 'custom_html'): ?>
              <?= e(substr(strip_tags($cfg['html_content'] ?? ''), 0, 60)) ?>…
            <?php else: ?>
              <em>Global data</em>
            <?php endif; ?>
          </td>
          <td class="actions">
            <?php if (in_array($comp['component_type'], ['page_hero','custom_html'])): ?>
              <button class="btn btn-ghost btn-xs"
                onclick="openCfg(<?= $comp['id'] ?>,<?= htmlspecialchars(json_encode($comp['component_type']), ENT_QUOTES) ?>,<?= htmlspecialchars(json_encode($comp['config']), ENT_QUOTES) ?>)">
                Configure
              </button>
            <?php endif; ?>
            <form method="POST" style="display:inline"
                  onsubmit="return confirm('Remove this component from the page?')">
              <input type="hidden" name="_csrf"   value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="action"  value="delete_component">
              <input type="hidden" name="comp_id" value="<?= $comp['id'] ?>">
              <button class="btn btn-danger btn-xs" type="submit">Remove</button>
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

<!-- Configure Modal -->
<div class="modal-overlay" id="cfg-modal">
  <div class="modal" style="max-width:580px;">
    <div class="modal-hd">
      <span class="modal-title" id="cfg-modal-title">Configure Component</span>
      <button class="modal-close" onclick="closeModal('cfg-modal')">&times;</button>
    </div>
    <form method="POST" enctype="multipart/form-data">
      <div class="modal-bd" id="cfg-modal-body">
        <input type="hidden" name="_csrf"     value="<?= e(csrfToken()) ?>">
        <input type="hidden" name="action"    value="save_config">
        <input type="hidden" name="comp_id"   id="cfg-comp-id">
        <input type="hidden" name="comp_type" id="cfg-comp-type">

        <!-- page_hero fields -->
        <div id="cfg-page-hero-fields">
          <div class="fg">
            <label>Heading (H1)</label>
            <input class="fc" type="text" name="cfg_heading" id="cfg-heading">
          </div>
          <div class="fg">
            <label>Breadcrumb Label</label>
            <input class="fc" type="text" name="cfg_breadcrumb" id="cfg-breadcrumb">
            <div class="hint">Shows as: Home › <em>label</em></div>
          </div>
          <div class="fg">
            <label>Background Image</label>
            <div id="cfg-bg-current-preview" style="margin-bottom:.4rem;"></div>
            <input type="hidden" name="cfg_bg_current" id="cfg-bg-current">
            <input class="fc" type="file" name="cfg_bg_image" accept="image/*" data-preview="cfg-bg-prev">
            <img id="cfg-bg-prev" class="img-preview" style="display:none;" src="" alt="">
          </div>
        </div>

        <!-- custom_html fields -->
        <div id="cfg-custom-html-fields" style="display:none;">
          <div class="fg">
            <label>HTML Content</label>
            <textarea class="fc" name="cfg_html" id="cfg-html" rows="8"
                      placeholder="<p>Your custom content here...</p>"></textarea>
            <div class="hint">Raw HTML — be careful with scripts.</div>
          </div>
        </div>
      </div>
      <div class="modal-ft">
        <button type="button" class="btn btn-ghost" onclick="closeModal('cfg-modal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
function openCfg(compId, compType, configJson) {
  const cfg = configJson ? JSON.parse(configJson) : {};
  document.getElementById('cfg-comp-id').value   = compId;
  document.getElementById('cfg-comp-type').value  = compType;

  document.getElementById('cfg-page-hero-fields').style.display  = 'none';
  document.getElementById('cfg-custom-html-fields').style.display = 'none';

  if (compType === 'page_hero') {
    document.getElementById('cfg-modal-title').textContent     = 'Configure Page Hero';
    document.getElementById('cfg-heading').value               = cfg.heading          || '';
    document.getElementById('cfg-breadcrumb').value            = cfg.breadcrumb_label || '';
    document.getElementById('cfg-bg-current').value            = cfg.background_image || '';
    const preview = document.getElementById('cfg-bg-current-preview');
    if (cfg.background_image) {
      preview.innerHTML = '<img src="../public/' + cfg.background_image + '" class="img-current" style="display:block;" onerror="this.style.display=\'none\'">';
    } else { preview.innerHTML = ''; }
    document.getElementById('cfg-page-hero-fields').style.display = 'block';
  } else if (compType === 'custom_html') {
    document.getElementById('cfg-modal-title').textContent = 'Configure Custom HTML';
    document.getElementById('cfg-html').value = cfg.html_content || '';
    document.getElementById('cfg-custom-html-fields').style.display = 'block';
  }
  openModal('cfg-modal');
}
</script>

<?php require_once '_footer.php'; ?>
