<?php
// Requires: $pdo
$images = $pdo->query('SELECT * FROM gallery_images ORDER BY sort_order ASC')->fetchAll();
?>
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
      <img src="<?= htmlspecialchars($img['image_path']) ?>"
           alt="<?= htmlspecialchars($img['alt_text'] ?? '') ?>"
           onclick="currentSlide(<?= $i+1 ?>)">
    <?php endforeach; ?>
  </div>
  <?php else: ?>
    <p style="text-align:center;color:var(--text-muted);padding:3rem;">No gallery photos yet.</p>
  <?php endif; ?>
</div>
<script>
(function(){
  let idx = 1, timer;
  const INTERVAL = 5000;
  function show(n) {
    const slides = document.getElementsByClassName('slide');
    const dots   = document.getElementsByClassName('dot');
    const thumbs = document.querySelectorAll('.thumb-row img');
    const fill   = document.getElementById('progressFill');
    if (!slides.length) return;
    if (n > slides.length) idx = 1;
    if (n < 1)            idx = slides.length;
    for (let i=0;i<slides.length;i++) slides[i].style.display='none';
    for (let i=0;i<dots.length;i++)  dots[i].classList.remove('active');
    thumbs.forEach(t=>t.classList.remove('active-thumb'));
    slides[idx-1].style.display='block';
    if (dots[idx-1])   dots[idx-1].classList.add('active');
    if (thumbs[idx-1]) thumbs[idx-1].classList.add('active-thumb');
    if (fill) fill.style.width=((idx/slides.length)*100)+'%';
  }
  window.plusSlides   = (n) => { clearInterval(timer); show(idx+=n); timer=setInterval(()=>show(++idx),INTERVAL); };
  window.currentSlide = (n) => { clearInterval(timer); show(idx=n);  timer=setInterval(()=>show(++idx),INTERVAL); };
  show(idx);
  timer = setInterval(()=>show(++idx), INTERVAL);
})();
</script>
