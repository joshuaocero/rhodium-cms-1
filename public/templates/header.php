<?php
// $currentPage: 'home' | 'about' | 'team' | 'gallery'
// $pageTitle: string
// $pdo must be available in calling scope

$slug        = $slug ?? 'home';
$currentPage = $currentPage ?? $slug;
$isHome      = ($slug === 'home');
$basePath    = $basePath ?? '';

// Fetch services for the Services dropdown
$services = $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY sort_order ASC')->fetchAll();

// Fetch nav items + subitems from DB (fall back to hardcoded defaults if tables missing)
try {
    $navItems = $pdo->query('SELECT * FROM nav_items WHERE active=1 ORDER BY sort_order ASC')->fetchAll();
    // Group subitems by nav_item_id
    $navSubAll = $pdo->query('SELECT * FROM nav_subitems WHERE active=1 ORDER BY nav_item_id, sort_order ASC')->fetchAll();
    $navSubs   = [];
    foreach ($navSubAll as $s) $navSubs[$s['nav_item_id']][] = $s;
} catch (Exception $e) {
    $navItems = [
        ['id'=>0,'label'=>'Home',     'type'=>'page',               'page_slug'=>'home',     'url'=>null],
        ['id'=>0,'label'=>'About',    'type'=>'page',               'page_slug'=>'about-us', 'url'=>null],
        ['id'=>0,'label'=>'Services', 'type'=>'services_dropdown',  'page_slug'=>null,       'url'=>null],
        ['id'=>0,'label'=>'Our Team', 'type'=>'page',               'page_slug'=>'our-team', 'url'=>null],
        ['id'=>0,'label'=>'Gallery',  'type'=>'page',               'page_slug'=>'gallery',  'url'=>null],
        ['id'=>0,'label'=>'Contact',  'type'=>'anchor',             'page_slug'=>null,       'url'=>'#footer'],
    ];
    $navSubs = [];
}

// Resolve a subitem URL: #anchors become index.php#anchor when not on home page
function resolveSubUrl(string $url, bool $isHome, string $basePath): string {
    if ($url[0] === '#') return $isHome ? $url : $basePath . 'index.php' . $url;
    return $url;
}

// Map a page-type nav item to its URL
function navItemUrl(array $item, string $basePath): string {
    if ($item['type'] === 'page') {
        $staticMap = ['home'=>'index.php','about-us'=>'about-us.php','our-team'=>'our-team.php','gallery'=>'gallery.php'];
        $file = $staticMap[$item['page_slug'] ?? ''] ?? 'page.php?slug=' . urlencode($item['page_slug'] ?? '');
        return $basePath . $file;
    }
    return $item['url'] ?? '#';
}
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php if (!empty($metaFacebook)): ?>
  <meta name="facebook-domain-verification" content="at5k9ecesam6tsxfh48xbmyqrh4huc" />
  <?php endif; ?>
  <title><?= htmlspecialchars($pageTitle ?? 'Rhodium Health') ?></title>
  <link rel="icon" href="<?= $basePath ?>favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --primary: #2E7D32; --primary-dark: #1B5E20; --primary-light: #4CAF50;
      --secondary: #FBC02D; --accent: #235A7C; --accent-light: #76bbe6;
      --light-bg: #FAFAF5; --text-dark: #1A1A2E; --text-muted: #5f6b7a;
      --text-light: #ffffff; --card-bg: #ffffff; --border: rgba(0,0,0,0.07);
      --shadow-sm: 0 2px 12px rgba(0,0,0,0.06); --shadow-md: 0 8px 32px rgba(0,0,0,0.10);
      --shadow-lg: 0 16px 48px rgba(0,0,0,0.14); --radius: 14px;
      --ease: 0.3s cubic-bezier(0.4,0,0.2,1);
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', system-ui, sans-serif; color: var(--text-dark); background: var(--light-bg); line-height: 1.65; -webkit-font-smoothing: antialiased; }
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: var(--light-bg); }
    ::-webkit-scrollbar-thumb { background: var(--primary-light); border-radius: 3px; }

    /* Header */
    header { background: linear-gradient(135deg,rgba(118,187,230,0.97),rgba(35,90,124,0.97)); backdrop-filter: blur(18px); -webkit-backdrop-filter: blur(18px); display: flex; align-items: center; justify-content: space-between; padding: 0.7rem 2.5rem; box-shadow: 0 2px 20px rgba(0,0,0,0.18); position: sticky; top: 0; z-index: 1000; transition: all 0.4s ease; }
    header.scrolled { background: rgba(30,70,100,0.97); padding: 0.5rem 2.5rem; box-shadow: 0 4px 28px rgba(0,0,0,0.28); }
    .logo-wrap { display: block; line-height: 0; }
    .logo-wrap img { height: 54px; border-radius: 10px; box-shadow: 0 0 18px rgba(0,90,127,0.45); transition: var(--ease); }
    .logo-wrap:hover img { transform: scale(1.04); }
    nav { display: flex; align-items: center; gap: 0.15rem; }
    nav a { text-decoration: none; color: rgba(255,255,255,0.88); padding: 0.42rem 0.82rem; font-weight: 500; font-size: 0.9rem; border-radius: 6px; letter-spacing: 0.01em; transition: var(--ease); }
    nav a:hover { color: var(--secondary); background: rgba(255,255,255,0.1); }
    .dropdown { position: relative; }
    .dropdown-content { display: none; position: absolute; top: calc(100% + 10px); left: 50%; transform: translateX(-50%); background: #fff; min-width: 270px; box-shadow: var(--shadow-lg); border-radius: var(--radius); overflow: hidden; border: 1px solid var(--border); }
    .dropdown:hover .dropdown-content, .dropdown.open .dropdown-content { display: block; }
    .dropdown-content a { display: block; color: var(--text-dark); padding: 10px 18px; font-size: 0.875rem; font-weight: 400; border-bottom: 1px solid #f2f2f2; background: #fff; border-radius: 0; transition: background var(--ease), color var(--ease); }
    .dropdown-content a:last-child { border-bottom: none; }
    .dropdown-content a:hover { background: #f0f9f1; color: var(--primary); }
    .menu-toggle { display: none; flex-direction: column; cursor: pointer; gap: 5px; padding: 4px; }
    .menu-toggle span { background: var(--text-light); height: 2.5px; width: 24px; border-radius: 2px; display: block; transition: var(--ease); }
    @media (max-width: 768px) {
      header { padding: 0.7rem 1.25rem; }
      nav { display: none; flex-direction: column; width: 100%; align-items: stretch; background: rgba(28,65,95,0.98); position: absolute; top: 100%; left: 0; padding: 0.75rem 0 1rem; box-shadow: 0 8px 24px rgba(0,0,0,0.2); gap: 0; }
      nav.show-dropdown { display: flex; }
      nav a { padding: 0.7rem 1.5rem; width: 100%; border-radius: 0; font-size: 0.95rem; text-align: left; }
      .dropdown { width: 100%; }
      .dropdown-content { position: static; transform: none; box-shadow: none; border-radius: 0; border: none; background: rgba(255,255,255,0.07); display: none; }
      .dropdown.open .dropdown-content { display: block; }
      .dropdown-content a { background: transparent; color: rgba(255,255,255,0.75); border-color: rgba(255,255,255,0.08); padding-left: 2.5rem; font-size: 0.85rem; }
      .dropdown-content a:hover { background: rgba(255,255,255,0.1); color: #fff; }
      .menu-toggle { display: flex; }
    }

    /* Reveal */
    .reveal { opacity: 0; transform: translateY(26px); transition: opacity 0.65s ease, transform 0.65s ease; }
    .reveal.visible { opacity: 1; transform: none; }

    /* Pre-footer */
    .pre-footer { background: #14212e; color: rgba(255,255,255,0.78); padding: 4.5rem 2.5rem 3.5rem; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; }
    .pre-footer .accent-line { width: 34px; height: 3px; background: var(--primary-light); border-radius: 2px; margin-bottom: 1.1rem; }
    .pre-footer h3 { font-size: 1.05rem; font-weight: 700; color: #fff; margin-bottom: 0.8rem; }
    .pre-footer h4 { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: var(--secondary); margin-bottom: 1rem; }
    .pre-footer p { font-size: 0.9rem; line-height: 1.75; color: rgba(255,255,255,0.55); }
    .pre-footer a { color: rgba(255,255,255,0.55); text-decoration: none; display: block; margin-bottom: 0.45rem; font-size: 0.9rem; transition: color var(--ease); }
    .pre-footer a:hover { color: #fff; }
    @media (max-width: 920px) { .pre-footer { grid-template-columns: 1fr 1fr; gap: 2.25rem; } }
    @media (max-width: 520px) { .pre-footer { grid-template-columns: 1fr; gap: 2rem; padding: 3rem 1.5rem; } }

    /* Footer */
    footer { background: var(--primary); color: rgba(255,255,255,0.8); text-align: center; padding: 1.2rem 2rem; font-size: 0.84rem; }

    <?php if (isset($extraCss)) echo $extraCss; ?>
  </style>
</head>
<body>

<header id="navbar">
  <a class="logo-wrap" href="<?= $basePath ?>index.php">
    <img src="<?= $basePath ?>img/Rhodium_Hospital.png" alt="Rhodium Mental Health Specialists" />
  </a>
  <div class="menu-toggle" id="mobile-menu">
    <span></span><span></span><span></span>
  </div>
  <nav id="main-nav">
    <?php foreach ($navItems as $ni):
      $niId    = $ni['id'] ?? 0;
      $niSubs  = $navSubs[$niId] ?? [];
      // services_dropdown with no manual subitems → fall back to services table
      $isServicesDrop = ($ni['type'] === 'services_dropdown' && empty($niSubs));
      $hasDropdown    = !empty($niSubs) || $isServicesDrop;
      $isActive       = ($ni['type'] === 'page' && ($ni['page_slug'] ?? '') === $slug);
    ?>
      <?php if ($hasDropdown): ?>
        <div class="dropdown" id="navDrop<?= $niId ?>">
          <a href="#"><?= htmlspecialchars($ni['label']) ?> &#9662;</a>
          <div class="dropdown-content">
            <?php if ($isServicesDrop): ?>
              <?php foreach ($services as $svc): ?>
                <a href="<?= $isHome ? '#'.htmlspecialchars($svc['anchor_id']) : $basePath.'index.php#'.htmlspecialchars($svc['anchor_id']) ?>">
                  <?= htmlspecialchars($svc['title']) ?>
                </a>
              <?php endforeach; ?>
            <?php else: ?>
              <?php foreach ($niSubs as $sub): ?>
                <a href="<?= htmlspecialchars(resolveSubUrl($sub['url'], $isHome, $basePath)) ?>">
                  <?= htmlspecialchars($sub['label']) ?>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= htmlspecialchars(navItemUrl($ni, $basePath)) ?>"<?= $isActive ? ' style="color:var(--secondary)"' : '' ?>>
          <?= htmlspecialchars($ni['label']) ?>
        </a>
      <?php endif; ?>
    <?php endforeach; ?>
  </nav>
</header>

<script>
window.addEventListener('scroll', () => {
  document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
});
const mobileMenu = document.getElementById('mobile-menu');
const mainNav    = document.getElementById('main-nav');
mobileMenu.addEventListener('click', () => mainNav.classList.toggle('show-dropdown'));

// Wire up all dropdowns generically
const allDropdowns = mainNav.querySelectorAll('.dropdown');
allDropdowns.forEach(dd => {
  dd.querySelector(':scope > a').addEventListener('click', (e) => {
    e.preventDefault(); e.stopPropagation();
    const isOpen = dd.classList.contains('open');
    allDropdowns.forEach(d => d.classList.remove('open'));
    if (!isOpen) dd.classList.add('open');
  });
});
document.addEventListener('click', (e) => {
  if (!mainNav.contains(e.target) && !mobileMenu.contains(e.target)) mainNav.classList.remove('show-dropdown');
  allDropdowns.forEach(dd => { if (!dd.contains(e.target)) dd.classList.remove('open'); });
});
mainNav.querySelectorAll('a:not(.dropdown > a)').forEach(link => {
  link.addEventListener('click', () => { if (window.innerWidth <= 768) mainNav.classList.remove('show-dropdown'); });
});
// Scroll reveal — deferred until the full DOM is ready
document.addEventListener('DOMContentLoaded', () => {
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), i * 70);
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));
});
</script>
