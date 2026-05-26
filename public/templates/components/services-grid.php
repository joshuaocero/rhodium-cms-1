<?php
// Requires: $pdo
$services = $pdo->query('SELECT * FROM services WHERE active=1 ORDER BY sort_order ASC')->fetchAll();
?>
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
        <img class="service-card-img" src="<?= htmlspecialchars($svc['image'] ?? '') ?>"
             alt="<?= htmlspecialchars($svc['title'] ?? '') ?>" />
      </div>
      <div class="service-card-body">
        <h3><?= htmlspecialchars($svc['title'] ?? '') ?></h3>
        <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
(function() {
  const cards = document.querySelectorAll('.service-card');
  function highlightCardById(id) {
    const card = document.getElementById(id);
    if (!card) return;
    card.classList.add('visible');
    card.scrollIntoView({ behavior: 'smooth', block: 'center' });
    cards.forEach(c => c.classList.remove('highlight', 'blur'));
    cards.forEach(c => {
      c.classList.add(c.id === id ? 'highlight' : 'blur');
      if (c.id === id) c.classList.add('visible');
    });
    setTimeout(() => cards.forEach(c => c.classList.remove('highlight', 'blur')), 3500);
  }
  document.querySelectorAll('.dropdown-content a').forEach(link => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (href && href.startsWith('#')) {
        e.preventDefault();
        const id = href.substring(1);
        history.pushState(null, '', href);
        highlightCardById(id);
        const dd = document.getElementById('servicesDropdown');
        if (dd) dd.classList.remove('open');
        const nav = document.getElementById('main-nav');
        if (nav) nav.classList.remove('show-dropdown');
      }
    });
  });
  window.addEventListener('DOMContentLoaded', () => {
    if (window.location.hash) {
      setTimeout(() => highlightCardById(window.location.hash.substring(1)), 150);
    }
  });
})();
</script>
