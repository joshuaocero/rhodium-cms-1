<?php
require_once '../includes/db.php';

$pageTitle   = 'Rhodium Health Specialists — Our Team';
$currentPage = 'team';
$basePath    = '';

$ph         = $pdo->query("SELECT * FROM page_heroes WHERE page_slug='our-team'")->fetch();
$categories = $pdo->query('SELECT * FROM team_categories ORDER BY sort_order')->fetchAll();
$allMembers = $pdo->query('SELECT * FROM team_members ORDER BY sort_order')->fetchAll();

$byCategory = [];
foreach ($allMembers as $m) $byCategory[$m['category_id']][] = $m;

$extraCss = '
  .page-hero { position:relative; background:url("' . htmlspecialchars($ph['background_image'] ?? 'img/our_team_v2.jpg') . '") center/cover no-repeat; height:52vh; min-height:320px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
  .page-hero::before { content:""; position:absolute; inset:0; background:linear-gradient(135deg,rgba(35,90,124,0.82) 0%,rgba(46,125,50,0.65) 100%); }
  .page-hero-content { position:relative; z-index:1; text-align:center; color:#fff; animation:heroUp 0.8s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
  .page-hero-content h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; margin-bottom:0.5rem; text-shadow:0 2px 16px rgba(0,0,0,0.3); }
  .breadcrumb { font-size:0.82rem; color:rgba(255,255,255,0.65); letter-spacing:0.04em; }
  .breadcrumb a { color:inherit; text-decoration:none; }
  .breadcrumb span { margin:0 0.4rem; }
  .team-wrap { max-width:1160px; margin:0 auto; padding:4.5rem 2rem 5rem; }
  .team-category { margin-bottom:4rem; }
  .category-label { display:flex; align-items:center; gap:0.75rem; margin-bottom:2.25rem; padding-bottom:1rem; border-bottom:2px solid #e8f5e9; }
  .category-label h2 { font-size:1.3rem; font-weight:800; color:var(--primary); line-height:1; }
  .count-badge { background:var(--primary); color:#fff; font-size:0.72rem; font-weight:700; padding:0.22rem 0.65rem; border-radius:50px; letter-spacing:0.04em; }
  .team-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:2rem 1.5rem; }
  .member-card { text-align:center; }
  .member-photo-ring { position:relative; width:140px; height:140px; margin:0 auto 1rem; }
  .member-photo-ring img { width:140px; height:140px; border-radius:50%; object-fit:cover; object-position:top; border:3px solid #e8f5e9; box-shadow:var(--shadow-sm); transition:border-color var(--ease),box-shadow var(--ease); display:block; }
  .member-card:hover .member-photo-ring img { border-color:var(--secondary); box-shadow:0 0 0 5px rgba(251,192,45,0.22),var(--shadow-sm); }
  .member-card h4 { font-size:0.9rem; font-weight:700; color:var(--primary); margin-bottom:0.25rem; line-height:1.3; }
  .member-card p { font-size:0.8rem; color:var(--text-muted); line-height:1.5; }
';

require_once 'templates/header.php';
?>

<section class="page-hero">
  <div class="page-hero-content">
    <p class="breadcrumb"><a href="index.php">Home</a><span>&rsaquo;</span><?= htmlspecialchars($ph['breadcrumb_label'] ?? 'Our Team') ?></p>
    <h1><?= htmlspecialchars($ph['heading'] ?? 'Our Team') ?></h1>
  </div>
</section>

<div class="team-wrap">
  <?php foreach ($categories as $cat): ?>
    <?php $members = $byCategory[$cat['id']] ?? []; ?>
    <?php if (empty($members)) continue; ?>
    <div class="team-category reveal">
      <div class="category-label">
        <h2><?= htmlspecialchars($cat['name']) ?></h2>
        <span class="count-badge"><?= count($members) ?></span>
      </div>
      <div class="team-grid">
        <?php foreach ($members as $m): ?>
        <div class="member-card">
          <div class="member-photo-ring">
            <img src="<?= htmlspecialchars($m['image'] ?? 'img/placeholder_male.jpg') ?>"
                 alt="<?= htmlspecialchars($m['name']) ?>"
                 onerror="this.src='img/placeholder_male.jpg'" />
          </div>
          <h4><?= htmlspecialchars($m['name']) ?></h4>
          <p><?= nl2br(htmlspecialchars($m['title'])) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require_once 'templates/footer-component.php'; ?>

<script>
const revealObs2 = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 120);
      revealObs2.unobserve(entry.target);
    }
  });
}, { threshold: 0.08 });
document.querySelectorAll('.team-category.reveal').forEach(el => revealObs2.observe(el));
</script>

</body>
</html>
