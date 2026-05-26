<?php
require_once '../includes/db.php';

// $slug may be pre-set by a wrapper (index.php, about-us.php etc.) or come from GET
if (!isset($slug)) {
    $slug = trim($_GET['slug'] ?? '');
    $slug = preg_replace('/[^a-z0-9\-]/', '', strtolower($slug));
}

if (!$slug) { http_response_code(404); die('Page not found.'); }

// Load page
$st = $pdo->prepare('SELECT * FROM pages WHERE slug=? AND is_published=1');
$st->execute([$slug]);
$page = $st->fetch();
if (!$page) { http_response_code(404); die('Page not found.'); }

// Load components
$st2 = $pdo->prepare('SELECT * FROM page_components WHERE page_id=? ORDER BY sort_order ASC');
$st2->execute([$page['id']]);
$components = $st2->fetchAll();

// Map slug to nav active page key
$navMap = ['home'=>'home','about-us'=>'about','our-team'=>'team','gallery'=>'gallery'];
$currentPage = $navMap[$slug] ?? '';
$isHome      = ($slug === 'home');
$basePath    = '';
$pageTitle   = htmlspecialchars($page['meta_title'] ?: $page['title']) . ' — Rhodium Health';

// Collect CSS needed by components present on this page
$usedTypes = array_unique(array_column($components, 'component_type'));

$cssDefs = [
'hero' => '
  .hero { position:relative; height:calc(100vh - 68px); min-height:540px; display:flex; align-items:center; justify-content:center; text-align:center; color:var(--text-light); overflow:hidden; }
  .hero-content { position:relative; z-index:2; max-width:800px; padding:0 2rem; animation:heroUp 0.9s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(32px)} to{opacity:1;transform:translateY(0)} }
  .hero-badge { display:inline-block; background:rgba(251,192,45,0.18); border:1px solid rgba(251,192,45,0.55); color:var(--secondary); font-size:0.75rem; font-weight:600; letter-spacing:0.12em; text-transform:uppercase; padding:0.35rem 1.1rem; border-radius:50px; margin-bottom:1.4rem; }
  .hero h1 { font-size:clamp(1.9rem,4.8vw,3.2rem); font-weight:800; line-height:1.18; margin-bottom:1.2rem; text-shadow:0 2px 18px rgba(0,0,0,0.28); }
  .hero p { font-size:1.05rem; opacity:0.9; max-width:560px; margin:0 auto 2.2rem; line-height:1.72; }
  .hero-btn { display:inline-block; background:var(--primary); color:#fff; text-decoration:none; font-weight:600; font-size:0.95rem; padding:0.82rem 2.1rem; border-radius:50px; box-shadow:0 6px 22px rgba(46,125,50,0.42); transition:var(--ease); }
  .hero-btn:hover { background:var(--primary-dark); transform:translateY(-2px); box-shadow:0 10px 30px rgba(46,125,50,0.5); }
  .scroll-hint { position:absolute; bottom:2rem; left:50%; transform:translateX(-50%); display:flex; flex-direction:column; align-items:center; gap:0.45rem; color:rgba(255,255,255,0.5); font-size:0.7rem; letter-spacing:0.1em; text-transform:uppercase; animation:nudge 2.2s ease infinite; }
  .scroll-hint::after { content:""; width:1px; height:36px; background:linear-gradient(to bottom,rgba(255,255,255,0.5),transparent); }
  @keyframes nudge { 0%,100%{transform:translateX(-50%) translateY(0)} 50%{transform:translateX(-50%) translateY(7px)} }',

'stats_strip' => '
  .stats-strip { background:#fff; border-bottom:1px solid var(--border); display:grid; grid-template-columns:repeat(4,1fr); box-shadow:var(--shadow-sm); }
  .stat-item { padding:1.8rem 1rem; text-align:center; border-right:1px solid var(--border); transition:background var(--ease); }
  .stat-item:last-child { border-right:none; }
  .stat-item:hover { background:#f7fcf7; }
  .stat-number { display:block; font-size:2.3rem; font-weight:800; color:var(--primary); line-height:1; margin-bottom:0.3rem; }
  .stat-label { font-size:0.78rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:0.09em; }
  @media(max-width:600px){ .stats-strip{grid-template-columns:repeat(2,1fr);} .stat-item:nth-child(2){border-right:none;} .stat-item:nth-child(3),.stat-item:nth-child(4){border-top:1px solid var(--border);} }',

'services_grid' => '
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
  .service-card.blur { filter:blur(2px); opacity:0.4; }',

'page_hero' => '
  .page-hero { position:relative; height:52vh; min-height:320px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
  .page-hero::before { content:""; position:absolute; inset:0; background:linear-gradient(135deg,rgba(35,90,124,0.82) 0%,rgba(46,125,50,0.65) 100%); }
  .page-hero-content { position:relative; z-index:1; text-align:center; color:#fff; animation:heroUp 0.8s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
  .page-hero-content h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; margin-bottom:0.5rem; text-shadow:0 2px 16px rgba(0,0,0,0.3); }
  .breadcrumb { font-size:0.82rem; color:rgba(255,255,255,0.65); letter-spacing:0.04em; }
  .breadcrumb a { color:inherit; text-decoration:none; }
  .breadcrumb a:hover { color:rgba(255,255,255,0.9); }
  .breadcrumb span { margin:0 0.4rem; }',

'about_content' => '
  main { max-width:1060px; margin:0 auto; padding:4.5rem 2rem 5rem; }
  .who-section { margin-bottom:4.5rem; }
  .section-eyebrow { display:inline-block; font-size:0.75rem; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--primary); margin-bottom:0.7rem; }
  .section-heading { font-size:clamp(1.6rem,3vw,2.1rem); font-weight:800; color:var(--text-dark); margin-bottom:1.4rem; line-height:1.2; }
  .who-body { font-size:1.02rem; color:var(--text-muted); line-height:1.78; max-width:820px; margin-bottom:1.75rem; }
  .pull-quote { border-left:4px solid var(--primary); background:linear-gradient(135deg,#f0f9f0,#fff); padding:1.4rem 1.8rem; border-radius:0 var(--radius) var(--radius) 0; font-size:1.05rem; font-style:italic; font-weight:600; color:var(--primary-dark); line-height:1.6; box-shadow:var(--shadow-sm); }',

'flip_cards' => '
  .flip-section { margin:4.5rem auto; max-width:1060px; padding:0 2rem; }
  .flip-section-header { text-align:center; margin-bottom:3rem; }
  .flip-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); gap:2rem; }
  .flip-card { perspective:1100px; height:300px; }
  .flip-card-inner { position:relative; width:100%; height:100%; transition:transform 0.72s cubic-bezier(0.4,0,0.2,1); transform-style:preserve-3d; }
  .flip-card:hover .flip-card-inner { transform:rotateY(180deg); }
  .flip-front,.flip-back { position:absolute; width:100%; height:100%; backface-visibility:hidden; -webkit-backface-visibility:hidden; border-radius:var(--radius); }
  .flip-front { background:#fff; border:1px solid var(--border); box-shadow:var(--shadow-sm); display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:2rem; }
  .flip-icon { width:64px; height:64px; border-radius:16px; display:flex; align-items:center; justify-content:center; margin-bottom:1.2rem; background:linear-gradient(135deg,#e8f5e9,#c8e6c9); }
  .flip-icon svg { width:32px; height:32px; stroke:var(--primary); }
  .flip-front h3 { font-size:1.2rem; font-weight:800; color:var(--primary); margin-bottom:0.4rem; }
  .flip-front p { font-size:0.82rem; color:var(--text-muted); font-weight:500; }
  .flip-back { background:linear-gradient(135deg,var(--primary),var(--primary-dark)); transform:rotateY(180deg); display:flex; flex-direction:column; align-items:center; justify-content:center; padding:2rem; text-align:center; color:#fff; }
  .flip-back h3 { font-size:0.72rem; font-weight:700; text-transform:uppercase; letter-spacing:0.12em; color:rgba(255,255,255,0.65); margin-bottom:0.8rem; }
  .flip-back p { font-size:0.93rem; line-height:1.7; color:rgba(255,255,255,0.9); }
  .flip-back ul { list-style:none; text-align:left; margin-top:0.5rem; }
  .flip-back ul li { font-size:0.88rem; line-height:1.65; color:rgba(255,255,255,0.88); padding:0.2rem 0; }
  .flip-back ul li::before { content:"✓ "; color:var(--secondary); font-weight:700; }
  .flip-hint { text-align:center; margin-top:1.25rem; font-size:0.78rem; color:var(--text-muted); }
  @media(max-width:600px){ .flip-card{height:260px;} }',

'team_display' => '
  .team-wrap { max-width:1160px; margin:0 auto; padding:4.5rem 2rem 5rem; }
  .team-category { margin-bottom:4rem; }
  .category-label { display:flex; align-items:center; gap:0.75rem; margin-bottom:2.25rem; padding-bottom:1rem; border-bottom:2px solid #e8f5e9; }
  .category-label h2 { font-size:1.3rem; font-weight:800; color:var(--primary); line-height:1; }
  .count-badge { background:var(--primary); color:#fff; font-size:0.72rem; font-weight:700; padding:0.22rem 0.65rem; border-radius:50px; }
  .team-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(160px,1fr)); gap:2rem 1.5rem; }
  .member-card { text-align:center; }
  .member-photo-ring { width:140px; height:140px; margin:0 auto 1rem; }
  .member-photo-ring img { width:140px; height:140px; border-radius:50%; object-fit:cover; object-position:top; border:3px solid #e8f5e9; box-shadow:var(--shadow-sm); transition:border-color var(--ease),box-shadow var(--ease); display:block; }
  .member-card:hover .member-photo-ring img { border-color:var(--secondary); box-shadow:0 0 0 5px rgba(251,192,45,0.22),var(--shadow-sm); }
  .member-card h4 { font-size:0.9rem; font-weight:700; color:var(--primary); margin-bottom:0.25rem; line-height:1.3; }
  .member-card p { font-size:0.8rem; color:var(--text-muted); line-height:1.5; }',

'gallery_slideshow' => '
  .gallery-wrap { max-width:1060px; margin:0 auto; padding:4rem 2rem 5rem; }
  .slideshow-container { position:relative; background:#0d1a24; border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-lg); }
  .slide { display:none; position:relative; animation:slideFade 0.5s ease; }
  @keyframes slideFade { from{opacity:0} to{opacity:1} }
  .slide img { width:100%; height:520px; object-fit:cover; display:block; }
  .caption { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top,rgba(0,0,0,0.75) 0%,transparent 100%); color:#fff; padding:2rem 1.5rem 1.25rem; font-size:1rem; font-weight:500; }
  .slide-btn { position:absolute; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.12); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,0.2); color:#fff; width:46px; height:46px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:700; transition:background var(--ease),transform var(--ease); z-index:10; }
  .slide-btn:hover { background:rgba(255,255,255,0.25); transform:translateY(-50%) scale(1.08); }
  .slide-btn.prev { left:1rem; } .slide-btn.next { right:1rem; }
  .slide-progress { position:absolute; bottom:0; left:0; right:0; height:3px; background:rgba(255,255,255,0.15); z-index:10; }
  .slide-progress-fill { height:100%; background:var(--secondary); transition:width 0.35s ease; }
  .dot-row { display:flex; justify-content:center; gap:0.5rem; margin-top:1.25rem; }
  .dot { width:8px; height:8px; border-radius:50%; background:#ccc; cursor:pointer; transition:background var(--ease),transform var(--ease); }
  .dot.active { background:var(--primary); transform:scale(1.3); }
  .thumb-row { display:flex; flex-wrap:wrap; gap:0.65rem; justify-content:center; margin-top:1.5rem; }
  .thumb-row img { width:106px; height:70px; object-fit:cover; border-radius:8px; cursor:pointer; opacity:0.6; border:2px solid transparent; transition:opacity var(--ease),border-color var(--ease),transform var(--ease); }
  .thumb-row img:hover { opacity:0.9; transform:scale(1.04); }
  .thumb-row img.active-thumb { opacity:1; border-color:var(--secondary); }
  @media(max-width:640px){ .slide img{height:280px;} .thumb-row img{width:80px;height:54px;} }',

'custom_html' => '
  .section-wrap { max-width:1160px; margin:0 auto; padding:5rem 2rem; }',
];

$extraCss = '';
foreach ($usedTypes as $type) {
    if (isset($cssDefs[$type])) $extraCss .= $cssDefs[$type];
}

require_once 'templates/header.php';

// Render components
foreach ($components as $comp) {
    $cfg = $comp['config'] ? json_decode($comp['config'], true) : [];
    $tpl = __DIR__ . '/templates/components/' . str_replace('_', '-', $comp['component_type']) . '.php';
    // gallery_slideshow → gallery-slideshow.php, services_grid → services-grid.php etc.
    if (file_exists($tpl)) {
        include $tpl;
    }
}

require_once 'templates/footer-component.php';
?>
</body>
</html>
