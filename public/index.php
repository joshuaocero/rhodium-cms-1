<?php
require_once '../includes/db.php';

$pageTitle   = 'Rhodium Health — Home';
$currentPage = 'home';
$basePath    = '';
$metaFacebook = true;

$hero     = $pdo->query('SELECT * FROM hero WHERE id=1')->fetch();
$stats    = $pdo->query('SELECT * FROM stats ORDER BY sort_order')->fetchAll();
$services = $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY sort_order')->fetchAll();

$extraCss = '
  .hero { position:relative; height:calc(100vh - 68px); min-height:540px; background: linear-gradient(135deg,rgba(35,90,124,0.78) 0%,rgba(46,125,50,0.6) 100%), url("' . htmlspecialchars($hero['background_image'] ?? 'img/rhodium_hero_photo.jpg') . '") center/cover no-repeat; display:flex; align-items:center; justify-content:center; text-align:center; color:var(--text-light); overflow:hidden; }
  .hero-content { position:relative; z-index:2; max-width:800px; padding:0 2rem; animation:heroUp 0.9s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(32px)} to{opacity:1;transform:translateY(0)} }
  .hero-badge { display:inline-block; background:rgba(251,192,45,0.18); border:1px solid rgba(251,192,45,0.55); color:var(--secondary); font-size:0.75rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; padding:0.35rem 1.1rem; border-radius:50px; margin-bottom:1.4rem; }
  .hero h1 { font-size:clamp(1.9rem,4.8vw,3.2rem); font-weight:800; line-height:1.18; margin-bottom:1.2rem; text-shadow:0 2px 18px rgba(0,0,0,0.28); }
  .hero p { font-size:1.05rem; font-weight:400; opacity:0.9; max-width:560px; margin:0 auto 2.2rem; line-height:1.72; }
  .hero-btn { display:inline-block; background:var(--primary); color:#fff; text-decoration:none; font-weight:600; font-size:0.95rem; padding:0.82rem 2.1rem; border-radius:50px; letter-spacing:0.02em; box-shadow:0 6px 22px rgba(46,125,50,0.42); transition:var(--ease); }
  .hero-btn:hover { background:var(--primary-dark); transform:translateY(-2px); box-shadow:0 10px 30px rgba(46,125,50,0.5); }
  .scroll-hint { position:absolute; bottom:2rem; left:50%; transform:translateX(-50%); display:flex; flex-direction:column; align-items:center; gap:0.45rem; color:rgba(255,255,255,0.5); font-size:0.7rem; letter-spacing:0.1em; text-transform:uppercase; animation:nudge 2.2s ease infinite; }
  .scroll-hint::after { content:""; width:1px; height:36px; background:linear-gradient(to bottom,rgba(255,255,255,0.5),transparent); }
  @keyframes nudge { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(7px)} }
  .stats-strip { background:#fff; border-bottom:1px solid var(--border); display:grid; grid-template-columns:repeat(4,1fr); box-shadow:var(--shadow-sm); }
  .stat-item { padding:1.8rem 1rem; text-align:center; border-right:1px solid var(--border); transition:background var(--ease); }
  .stat-item:last-child { border-right:none; }
  .stat-item:hover { background:#f7fcf7; }
  .stat-number { display:block; font-size:2.3rem; font-weight:800; color:var(--primary); line-height:1; margin-bottom:0.3rem; }
  .stat-label { font-size:0.78rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.09em; }
  @media(max-width:600px){ .stats-strip{grid-template-columns:repeat(2,1fr);} .stat-item:nth-child(2){border-right:none;} .stat-item:nth-child(3),.stat-item:nth-child(4){border-top:1px solid var(--border);} }
  .section-wrap { max-width:1160px; margin:0 auto; padding:5rem 2rem; }
  .section-header { text-align:center; margin-bottom:3.5rem; }
  .eyebrow { display:inline-block; font-size:0.75rem; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--primary); margin-bottom:0.7rem; }
  .section-title { font-size:clamp(1.65rem,3vw,2.25rem); font-weight:800; color:var(--text-dark); margin-bottom:0.7rem; line-height:1.2; }
  .section-sub { color:var(--text-muted); font-size:1rem; max-width:520px; margin:0 auto; line-height:1.65; }
  .services-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(320px,1fr)); gap:1.75rem; }
  .service-card { background:var(--card-bg); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-sm); border:1px solid var(--border); transition:transform var(--ease),box-shadow var(--ease),border-color var(--ease); position:relative; }
  .service-card::after { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg,var(--primary),var(--primary-light)); transform:scaleX(0); transform-origin:left; transition:transform 0.4s ease; }
  .service-card:hover { transform:translateY(-7px); box-shadow:var(--shadow-md); border-color:transparent; }
  .service-card:hover::after { transform:scaleX(1); }
  .service-card-img-wrap { overflow:hidden; }
  .service-card-img { width:100%; height:190px; object-fit:cover; display:block; transition:transform 0.55s ease; }
  .service-card:hover .service-card-img { transform:scale(1.05); }
  .service-card-body { padding:1.4rem 1.5rem 1.65rem; }
  .service-card-body h3 { font-size:1rem; font-weight:700; color:var(--primary); margin-bottom:0.5rem; line-height:1.35; }
  .service-card-body p { font-size:0.9rem; color:var(--text-muted); line-height:1.65; }
  .service-card.highlight { transform:translateY(-8px) scale(1.02); box-shadow:0 0 0 3px var(--secondary),var(--shadow-md); z-index:2; }
  .service-card.blur { filter:blur(2px); opacity:0.4; }
';

require_once 'templates/header.php';
?>

<!-- Hero -->
<section class="hero" id="home">
  <div class="hero-content">
    <span class="hero-badge"><?= htmlspecialchars($hero['badge_text'] ?? '') ?></span>
    <h1><?= htmlspecialchars($hero['heading'] ?? '') ?></h1>
    <p><?= htmlspecialchars($hero['subheading'] ?? '') ?></p>
    <a href="<?= htmlspecialchars($hero['cta_link'] ?? '#footer') ?>" class="hero-btn"><?= htmlspecialchars($hero['cta_text'] ?? 'Book a Consultation') ?> &rarr;</a>
  </div>
  <div class="scroll-hint">Scroll</div>
</section>

<!-- Stats Strip -->
<div class="stats-strip">
  <?php foreach ($stats as $stat): ?>
  <div class="stat-item">
    <span class="stat-number"><?= htmlspecialchars($stat['value']) ?></span>
    <span class="stat-label"><?= htmlspecialchars($stat['label']) ?></span>
  </div>
  <?php endforeach; ?>
</div>

<!-- Services -->
<div class="section-wrap" id="services">
  <div class="section-header reveal">
    <span class="eyebrow">What We Offer</span>
    <h2 class="section-title">Our Key Services</h2>
    <p class="section-sub">Comprehensive, evidence-based mental health interventions designed around you.</p>
  </div>
  <div class="services-grid">
    <?php foreach ($services as $svc): ?>
    <div class="service-card reveal" id="<?= htmlspecialchars($svc['anchor_id'] ?? '') ?>">
      <div class="service-card-img-wrap">
        <img class="service-card-img" src="<?= htmlspecialchars($svc['image'] ?? '') ?>" alt="<?= htmlspecialchars($svc['title'] ?? '') ?>" />
      </div>
      <div class="service-card-body">
        <h3><?= htmlspecialchars($svc['title'] ?? '') ?></h3>
        <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once 'templates/footer-component.php'; ?>

<script>
  const cards = document.querySelectorAll('.service-card');

  function highlightCardById(id) {
    const card = document.getElementById(id);
    if (!card) return;

    // Force the target card visible immediately so the reveal opacity:0 doesn't hide it
    card.classList.add('visible');
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });

    cards.forEach(c => c.classList.remove('highlight', 'blur'));
    cards.forEach(c => {
      if (c.id === id) {
        c.classList.add('highlight', 'visible');
      } else {
        c.classList.add('blur');
      }
    });

    setTimeout(() => cards.forEach(c => c.classList.remove('highlight', 'blur')), 3500);
  }

  document.querySelectorAll('.dropdown-content a').forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (href && href.startsWith('#')) {
        e.preventDefault();
        const id = href.substring(1);
        history.pushState(null, '', href);   // add anchor to URL
        highlightCardById(id);
        servicesDropdown.classList.remove('open');
        mainNav.classList.remove('show-dropdown'); // close mobile nav too
      }
    });
  });

  // On page load with a hash (e.g. arriving from another page via index.php#acute)
  window.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash) {
      // Small delay so scrollIntoView works after layout is complete
      setTimeout(() => highlightCardById(window.location.hash.substring(1)), 150);
    }
  });
</script>
</body>
</html>
