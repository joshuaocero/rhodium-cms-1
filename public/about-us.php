<?php
require_once '../includes/db.php';

$pageTitle   = 'Rhodium Health Specialists — About Us';
$currentPage = 'about';
$basePath    = '';

$ph    = $pdo->query("SELECT * FROM page_heroes WHERE page_slug='about-us'")->fetch();
$about = $pdo->query('SELECT * FROM about_us WHERE id=1')->fetch();
$cards = $pdo->query('SELECT * FROM flip_cards ORDER BY sort_order')->fetchAll();

$extraCss = '
  .page-hero { position:relative; background:url("' . htmlspecialchars($ph['background_image'] ?? 'img/nappy-0fzhWloZ8Rc-unsplash_v2.jpg') . '") center/cover no-repeat; height:52vh; min-height:320px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
  .page-hero::before { content:""; position:absolute; inset:0; background:linear-gradient(135deg,rgba(35,90,124,0.82) 0%,rgba(46,125,50,0.65) 100%); }
  .page-hero-content { position:relative; z-index:1; text-align:center; color:#fff; animation:heroUp 0.8s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
  .page-hero-content h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; margin-bottom:0.5rem; text-shadow:0 2px 16px rgba(0,0,0,0.3); }
  .breadcrumb { font-size:0.82rem; color:rgba(255,255,255,0.65); letter-spacing:0.04em; }
  .breadcrumb a { color:inherit; text-decoration:none; }
  .breadcrumb a:hover { color:rgba(255,255,255,0.9); }
  .breadcrumb span { margin:0 0.4rem; }
  main { max-width:1060px; margin:0 auto; padding:4.5rem 2rem 5rem; }
  .who-section { margin-bottom:4.5rem; }
  .section-eyebrow { display:inline-block; font-size:0.75rem; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--primary); margin-bottom:0.7rem; }
  .section-heading { font-size:clamp(1.6rem,3vw,2.1rem); font-weight:800; color:var(--text-dark); margin-bottom:1.4rem; line-height:1.2; }
  .who-body { font-size:1.02rem; color:var(--text-muted); line-height:1.78; max-width:820px; margin-bottom:1.75rem; }
  .pull-quote { border-left:4px solid var(--primary); background:linear-gradient(135deg,#f0f9f0,#fff); padding:1.4rem 1.8rem; border-radius:0 var(--radius) var(--radius) 0; font-size:1.05rem; font-style:italic; font-weight:600; color:var(--primary-dark); line-height:1.6; box-shadow:var(--shadow-sm); }
  .flip-section { margin-top:4.5rem; }
  .flip-section-header { text-align:center; margin-bottom:3rem; }
  .flip-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:2rem; }
  .flip-card { perspective:1100px; height:300px; cursor:default; }
  .flip-card-inner { position:relative; width:100%; height:100%; transition:transform 0.72s cubic-bezier(0.4,0,0.2,1); transform-style:preserve-3d; }
  .flip-card:hover .flip-card-inner { transform:rotateY(180deg); }
  .flip-front,.flip-back { position:absolute; width:100%; height:100%; backface-visibility:hidden; -webkit-backface-visibility:hidden; border-radius:var(--radius); }
  .flip-front { background:#fff; border:1px solid var(--border); box-shadow:var(--shadow-sm); display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:2rem; }
  .flip-icon { width:64px; height:64px; border-radius:16px; display:flex; align-items:center; justify-content:center; margin-bottom:1.2rem; background:linear-gradient(135deg,#e8f5e9,#c8e6c9); }
  .flip-icon svg { width:32px; height:32px; stroke:var(--primary); }
  .flip-front h3 { font-size:1.2rem; font-weight:800; color:var(--primary); margin-bottom:0.4rem; }
  .flip-front p { font-size:0.82rem; color:var(--text-muted); font-weight:500; letter-spacing:0.04em; }
  .flip-back { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); transform:rotateY(180deg); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:2rem; text-align:center; color:#fff; }
  .flip-back h3 { font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.65); margin-bottom:0.8rem; }
  .flip-back p { font-size:0.93rem; line-height:1.7; color:rgba(255,255,255,0.9); }
  .flip-back ul { list-style:none; text-align:left; margin-top:0.5rem; }
  .flip-back ul li { font-size:0.88rem; line-height:1.65; color:rgba(255,255,255,0.88); padding:0.2rem 0; }
  .flip-back ul li::before { content:"✓ "; color:var(--secondary); font-weight:700; }
  .flip-hint { text-align:center; margin-top:1.25rem; font-size:0.78rem; color:var(--text-muted); letter-spacing:0.04em; }
  @media(max-width:600px){ .flip-card{height:260px;} }
';

require_once 'templates/header.php';
?>

<section class="page-hero">
  <div class="page-hero-content">
    <p class="breadcrumb"><a href="index.php">Home</a><span>&rsaquo;</span><?= htmlspecialchars($ph['breadcrumb_label'] ?? 'About Us') ?></p>
    <h1><?= htmlspecialchars($ph['heading'] ?? 'About Us') ?></h1>
  </div>
</section>

<main>
  <section class="who-section reveal">
    <span class="section-eyebrow"><?= htmlspecialchars($about['eyebrow'] ?? '') ?></span>
    <h2 class="section-heading"><?= htmlspecialchars($about['heading'] ?? '') ?></h2>
    <?php if (!empty($about['body_para1'])): ?>
      <p class="who-body"><?= htmlspecialchars($about['body_para1']) ?></p>
    <?php endif; ?>
    <?php if (!empty($about['body_para2'])): ?>
      <p class="who-body"><?= htmlspecialchars($about['body_para2']) ?></p>
    <?php endif; ?>
    <?php if (!empty($about['pull_quote'])): ?>
      <blockquote class="pull-quote">"<?= htmlspecialchars($about['pull_quote']) ?>"</blockquote>
    <?php endif; ?>
  </section>

  <section class="flip-section reveal">
    <div class="flip-section-header">
      <span class="section-eyebrow"><?= htmlspecialchars($about['flip_section_eyebrow'] ?? '') ?></span>
      <h2 class="section-heading"><?= htmlspecialchars($about['flip_section_heading'] ?? '') ?></h2>
    </div>
    <div class="flip-grid">
      <?php foreach ($cards as $card): ?>
      <div class="flip-card">
        <div class="flip-card-inner">
          <div class="flip-front">
            <div class="flip-icon">
              <?php if (!empty($card['front_icon_svg'])): ?>
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                  <?= $card['front_icon_svg'] ?>
                </svg>
              <?php else: ?>
                <svg viewBox="0 0 24 24" fill="none" stroke-width="1.8"><circle cx="12" cy="12" r="9"/></svg>
              <?php endif; ?>
            </div>
            <h3><?= htmlspecialchars($card['front_title']) ?></h3>
            <p><?= htmlspecialchars($card['front_hint'] ?? 'Hover to learn more') ?></p>
          </div>
          <div class="flip-back">
            <h3><?= htmlspecialchars($card['back_title'] ?? $card['front_title']) ?></h3>
            <?php if ($card['back_content_type'] === 'list'): ?>
              <ul>
                <?php foreach (array_filter(explode("\n", $card['back_content'])) as $item): ?>
                  <li><?= htmlspecialchars(trim($item)) ?></li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p><?= htmlspecialchars($card['back_content']) ?></p>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="flip-hint"><?= htmlspecialchars($about['flip_hint'] ?? 'Hover over each card to reveal details') ?></p>
  </section>
</main>

<?php require_once 'templates/footer-component.php'; ?>

</body>
</html>
