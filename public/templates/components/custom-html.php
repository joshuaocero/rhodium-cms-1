<?php
// Requires: $cfg (array with html_content)
$html = $cfg['html_content'] ?? '';
if (trim($html) === '') return;
?>
<div class="section-wrap">
  <?= $html ?>
</div>
