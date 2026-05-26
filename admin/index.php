<?php
require_once '../includes/auth.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
requireLogin();

$pageTitle  = 'Dashboard';
$activePage = 'dashboard';

$counts = [
    'pages'    => (int) @$pdo->query('SELECT COUNT(*) FROM pages')->fetchColumn(),
    'services' => $pdo->query('SELECT COUNT(*) FROM services')->fetchColumn(),
    'team'     => $pdo->query('SELECT COUNT(*) FROM team_members')->fetchColumn(),
    'gallery'  => $pdo->query('SELECT COUNT(*) FROM gallery_images')->fetchColumn(),
    'stats'    => $pdo->query('SELECT COUNT(*) FROM stats')->fetchColumn(),
    'cards'    => $pdo->query('SELECT COUNT(*) FROM flip_cards')->fetchColumn(),
];

require_once '_header.php';
?>

<div class="dash-grid">
  <div class="stat-tile"><div class="n"><?= $counts['pages'] ?></div><div class="l">Pages</div></div>
  <div class="stat-tile"><div class="n"><?= $counts['services'] ?></div><div class="l">Services</div></div>
  <div class="stat-tile"><div class="n"><?= $counts['team'] ?></div><div class="l">Team Members</div></div>
  <div class="stat-tile"><div class="n"><?= $counts['gallery'] ?></div><div class="l">Gallery Images</div></div>
  <div class="stat-tile"><div class="n"><?= $counts['stats'] ?></div><div class="l">Stats</div></div>
  <div class="stat-tile"><div class="n"><?= $counts['cards'] ?></div><div class="l">Flip Cards</div></div>
</div>

<div class="card">
  <div class="card-hd"><span class="card-title">Quick Edit</span></div>
  <div class="card-bd">
    <div class="ql-grid">

      <a href="pages.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div>
        <div><div class="ql-t">Pages</div><div class="ql-s">Create &amp; manage pages</div></div>
      </a>

      <a href="nav.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg></div>
        <div><div class="ql-t">Navigation</div><div class="ql-s">Menu links &amp; order</div></div>
      </a>

      <a href="hero.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg></div>
        <div><div class="ql-t">Hero Banner</div><div class="ql-s">Heading, CTA, image</div></div>
      </a>

      <a href="stats.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
        <div><div class="ql-t">Stats Strip</div><div class="ql-s">Numbers &amp; labels</div></div>
      </a>

      <a href="services.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg></div>
        <div><div class="ql-t">Services</div><div class="ql-s">Add, edit, delete services</div></div>
      </a>

      <a href="page-heroes.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg></div>
        <div><div class="ql-t">Page Heroes</div><div class="ql-s">About, Team, Gallery banners</div></div>
      </a>

      <a href="about-content.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg></div>
        <div><div class="ql-t">About Us Text</div><div class="ql-s">Story, pull quote</div></div>
      </a>

      <a href="flip-cards.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 3l4 2-4 2M8 21l-4-2 4-2"/></svg></div>
        <div><div class="ql-t">Flip Cards</div><div class="ql-s">Vision, Mission, Values</div></div>
      </a>

      <a href="team.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
        <div><div class="ql-t">Our Team</div><div class="ql-s">Categories &amp; members</div></div>
      </a>

      <a href="gallery.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg></div>
        <div><div class="ql-t">Gallery</div><div class="ql-s">Photos &amp; captions</div></div>
      </a>

      <a href="pre-footer.php" class="ql-card">
        <div class="ql-icon"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg></div>
        <div><div class="ql-t">Footer</div><div class="ql-s">Address, links, copyright</div></div>
      </a>

    </div>
  </div>
</div>

<?php require_once '_footer.php'; ?>
