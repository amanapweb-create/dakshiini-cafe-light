<?php
$pageSlug = 'gallery';
require_once __DIR__ . '/includes/header.php';

$photos = $pdo->query("SELECT * FROM gallery_items WHERE type = 'photo' ORDER BY sort_order ASC, id DESC")->fetchAll();
$reels  = $pdo->query("SELECT * FROM gallery_items WHERE type = 'reel' ORDER BY sort_order ASC, id DESC")->fetchAll();
?>

<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">Photos &amp; Reels</span>
    <h1>Gallery</h1>
    <p class="lede">A look inside our kitchen, dining room, and favourite plates.</p>
  </div>
</section>

<?php if ($photos): ?>
<section class="sec">
  <div class="wrap">
    <div class="sec-head"><h2>Photos</h2></div>
    <div class="grid3">
      <?php foreach ($photos as $p): ?>
        <div class="cardx">
          <div class="pic"><img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></div>
          <?php if ($p['title']): ?><div class="cbody"><p><?= e($p['title']) ?></p></div><?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($reels): ?>
<section class="sec alt">
  <div class="wrap">
    <div class="sec-head"><h2>Instagram Reels</h2></div>
    <div class="vids">
      <?php foreach ($reels as $i => $rl): ?>
        <a class="vid" href="<?= e($rl['reel_url']) ?>" target="_blank" rel="noopener">
          <img src="<?= e($rl['image']) ?>" alt="<?= e($rl['title']) ?>" loading="lazy">
          <span class="play" aria-hidden="true"></span>
          <div class="vid-cap"><small>Reel <?= $i + 1 ?> · Instagram</small><?= e($rl['title']) ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
