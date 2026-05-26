<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$activePage = $activePage ?? '';
$pageTitle  = $pageTitle  ?? 'CMS Admin';
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= e($pageTitle) ?> — Rhodium CMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/admin.css">
</head>
<body>
<div class="al">

  <!-- Sidebar -->
  <aside class="sb">
    <div class="sb-logo">
      <img src="../public/img/Rhodium_Hospital.png" alt="Rhodium" onerror="this.style.display='none'">
      <div>
        <div class="site-name">Rhodium CMS</div>
        <div class="cms-tag">Admin Panel</div>
      </div>
    </div>

    <nav class="sb-nav">
      <div class="nav-sec">General</div>
      <a href="index.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
        Dashboard
      </a>
      <a href="pages.php" class="<?= $activePage === 'pages' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Pages
      </a>
      <a href="nav.php" class="<?= $activePage === 'nav' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        Navigation
      </a>

      <div class="nav-sec">Homepage</div>
      <a href="hero.php" class="<?= $activePage === 'hero' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
        Hero Banner
      </a>
      <a href="stats.php" class="<?= $activePage === 'stats' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        Stats Strip
      </a>
      <a href="services.php" class="<?= $activePage === 'services' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><line x1="9" y1="12" x2="15" y2="12"/><line x1="9" y1="16" x2="13" y2="16"/></svg>
        Services
      </a>

      <div class="nav-sec">Inner Pages</div>
      <a href="page-heroes.php" class="<?= $activePage === 'page-heroes' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
        Page Heroes
      </a>
      <a href="about-content.php" class="<?= $activePage === 'about' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        About Us Text
      </a>
      <a href="flip-cards.php" class="<?= $activePage === 'flip-cards' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M16 3l4 2-4 2M8 21l-4-2 4-2"/></svg>
        Flip Cards
      </a>
      <a href="team.php" class="<?= $activePage === 'team' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
        Our Team
      </a>
      <a href="gallery.php" class="<?= $activePage === 'gallery' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
        Gallery
      </a>

      <div class="nav-sec">Global</div>
      <a href="pre-footer.php" class="<?= $activePage === 'pre-footer' ? 'active' : '' ?>">
        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
        Pre-footer &amp; Footer
      </a>
    </nav>

    <div class="sb-foot">
      <a href="logout.php">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
        Sign out
      </a>
    </div>
  </aside>

  <!-- Main -->
  <div class="mc">
    <div class="topbar">
      <h1><?= e($pageTitle) ?></h1>
      <div class="topbar-r">
        <a href="../public/index.php" target="_blank" class="view-site-btn">View Site ↗</a>
      </div>
    </div>
    <div class="ca">
      <?= renderFlash() ?>
