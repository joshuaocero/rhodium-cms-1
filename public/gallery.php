<?php
require_once '../includes/db.php';

$pageTitle   = 'Rhodium Health Specialists — Gallery';
$currentPage = 'gallery';
$basePath    = '';

$ph     = $pdo->query("SELECT * FROM page_heroes WHERE page_slug='gallery'")->fetch();
$images = $pdo->query('SELECT * FROM gallery_images ORDER BY sort_order')->fetchAll();

$extraCss = '
  .page-hero { position:relative; background:url("' . htmlspecialchars($ph['background_image'] ?? 'img/our_team_v2.jpg') . '") center/cover no-repeat; height:52vh; min-height:320px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
  .page-hero::before { content:""; position:absolute; inset:0; background:linear-gradient(135deg,rgba(35,90,124,0.82) 0%,rgba(46,125,50,0.65) 100%); }
  .page-hero-content { position:relative; z-index:1; text-align:center; color:#fff; animation:heroUp 0.8s ease both; }
  @keyframes heroUp { from{opacity:0;transform:translateY(24px)} to{opacity:1;transform:translateY(0)} }
  .page-hero-content h1 { font-size:clamp(2rem,5vw,3.2rem); font-weight:800; margin-bottom:0.5rem; text-shadow:0 2px 16px rgba(0,0,0,0.3); }
  .breadcrumb { font-size:0.82rem; color:rgba(255,255,255,0.65); letter-spacing:0.04em; }
  .breadcrumb a { color:inherit; text-decoration:none; }
  .breadcrumb span { margin:0 0.4rem; }
  .gallery-wrap { max-width:1060px; margin:0 auto; padding:4rem 2rem 5rem; }
  .slideshow-container { position:relative; background:#0d1a24; border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow-lg); }
  .slide { display:none; position:relative; animation:slideFade 0.5s ease; }
  @keyframes slideFade { from{opacity:0} to{opacity:1} }
  .slide img { width:100%; height:520px; object-fit:cover; display:block; }
  .caption { position:absolute; bottom:0; left:0; right:0; background:linear-gradient(to top,rgba(0,0,0,0.75) 0%,transparent 100%); color:#fff; padding:2rem 1.5rem 1.25rem; font-size:1rem; font-weight:500; letter-spacing:0.01em; }
  .slide-btn { position:absolute; top:50%; transform:translateY(-50%); background:rgba(255,255,255,0.12); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,0.2); color:#fff; width:46px; height:46px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:1.1rem; font-weight:700; transition:background var(--ease),transform var(--ease); user-select:none; z-index:10; }
  .slide-btn:hover { background:rgba(255,255,255,0.25); transform:translateY(-50%) scale(1.08); }
  .slide-btn.prev { left:1rem; }
  .slide-btn.next { right:1rem; }
  .slide-progress { position:absolute; bottom:0; left:0; right:0; height:3px; background:rgba(255,255,255,0.15); z-index:10; }
  .slide-progress-fill { height:100%; background:var(--secondary); transition:width 0.35s ease; }
  .dot-row { display:flex; justify-content:center; gap:0.5rem; margin-top:1.25rem; }
  .dot { width:8px; height:8px; border-radius:50%; background:#ccc; cursor:pointer; transition:background var(--ease),transform var(--ease); }
  .dot.active { background:var(--primary); transform:scale(1.3); }
  .dot:hover { background:var(--primary-light); }
  .thumb-row { display:flex; flex-wrap:wrap; gap:0.65rem; justify-content:center; margin-top:1.5rem; }
  .thumb-row img { width:106px; height:70px; object-fit:cover; border-radius:8px; cursor:pointer; opacity:0.6; border:2px solid transparent; transition:opacity var(--ease),border-color var(--ease),transform var(--ease); }
  .thumb-row img:hover { opacity:0.9; transform:scale(1.04); }
  .thumb-row img.active-thumb { opacity:1; border-color:var(--secondary); }
  @media(max-width:640px){ .slide img{height:280px;} .thumb-row img{width:80px;height:54px;} }
';

require_once 'templates/header.php';
?>

<section class="page-hero">
  <div class="page-hero-content">
    <p class="breadcrumb"><a href="index.php">Home</a><span>&rsaquo;</span><?= htmlspecialchars($ph['breadcrumb_label'] ?? 'Gallery') ?></p>
    <h1><?= htmlspecialchars($ph['heading'] ?? 'Photo Gallery') ?></h1>
  </div>
</section>

<div class="gallery-wrap">
  <?php if (!empty($images)): ?>
  <div class="slideshow-container">
    <?php foreach ($images as $img): ?>
    <div class="slide">
      <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="<?= htmlspecialchars($img['alt_text'] ?? '') ?>">
      <?php if (!empty($img['caption'])): ?>
        <div class="caption"><?= htmlspecialchars($img['caption']) ?></div>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <button class="slide-btn prev" onclick="plusSlides(-1)">&#8592;</button>
    <button class="slide-btn next" onclick="plusSlides(1)">&#8594;</button>
    <div class="slide-progress"><div class="slide-progress-fill" id="progressFill"></div></div>
  </div>

  <div class="dot-row">
    <?php foreach ($images as $i => $img): ?>
      <span class="dot" onclick="currentSlide(<?= $i+1 ?>)"></span>
    <?php endforeach; ?>
  </div>

  <div class="thumb-row">
    <?php foreach ($images as $i => $img): ?>
      <img src="<?= htmlspecialchars($img['image_path']) ?>" alt="<?= htmlspecialchars($img['alt_text'] ?? '') ?>" onclick="currentSlide(<?= $i+1 ?>)">
    <?php endforeach; ?>
  </div>
  <?php else: ?>
    <p style="text-align:center;color:var(--text-muted);padding:3rem;">No gallery photos yet.</p>
  <?php endif; ?>
</div>

<?php require_once 'templates/footer-component.php'; ?>

<script>
let slideIndex = 1;
const INTERVAL = 5000;
let timer;
function showSlides(n) {
  const slides = document.getElementsByClassName('slide');
  const dots   = document.getElementsByClassName('dot');
  const thumbs = document.querySelectorAll('.thumb-row img');
  const fill   = document.getElementById('progressFill');
  if (!slides.length) return;
  if (n > slides.length) slideIndex = 1;
  if (n < 1)            slideIndex = slides.length;
  for (let i = 0; i < slides.length; i++) slides[i].style.display = 'none';
  for (let i = 0; i < dots.length; i++)  dots[i].classList.remove('active');
  thumbs.forEach(t => t.classList.remove('active-thumb'));
  slides[slideIndex-1].style.display = 'block';
  if (dots[slideIndex-1]) dots[slideIndex-1].classList.add('active');
  if (thumbs[slideIndex-1]) thumbs[slideIndex-1].classList.add('active-thumb');
  if (fill) fill.style.width = ((slideIndex / slides.length) * 100) + '%';
}
function plusSlides(n) { resetTimer(); showSlides(slideIndex += n); }
function currentSlide(n) { resetTimer(); showSlides(slideIndex = n); }
function resetTimer() { clearInterval(timer); timer = setInterval(() => showSlides(++slideIndex), INTERVAL); }
showSlides(slideIndex);
timer = setInterval(() => showSlides(++slideIndex), INTERVAL);
</script>

</body>
</html>
