<?php
$pageSlug = 'menu';
require_once __DIR__ . '/includes/header.php';

$cats = $pdo->query("SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC")->fetchAll();
$itemsStmt = $pdo->prepare("SELECT * FROM menu_items WHERE category_id = ? AND is_available = 1 ORDER BY sort_order ASC, id ASC");
?>

<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">100% Pure Veg · Pure Ghee</span>
    <h1>Our Menu</h1>
    <p class="lede">Freshly steamed, stone-ground, and roasted to order in Sector 18, Noida.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <?php foreach ($cats as $c): ?>
      <?php
      $itemsStmt->execute([$c['id']]);
      $items = $itemsStmt->fetchAll();
      if (!$items) continue;
      ?>
      <div id="<?= e($c['slug']) ?>" style="margin-bottom:48px">
        <div class="sec-head">
          <h2><?= e($c['name']) ?></h2>
          <?php if ($c['subtitle']): ?><p class="lede"><?= e($c['subtitle']) ?></p><?php endif; ?>
        </div>
        <div class="grid3">
          <?php foreach ($items as $it): ?>
            <article class="cardx">
              <div class="pic">
                <img src="<?= e($it['image'] ?: 'img/logo-mark.webp') ?>" alt="<?= e($it['name']) ?>" loading="lazy" width="600" height="450">
                <?php if ($it['badge']): ?><span class="best"><?= e($it['badge']) ?></span><?php endif; ?>
              </div>
              <div class="cbody">
                <h3><?= e($it['name']) ?></h3>
                <p><?= e($it['description']) ?></p>
                <div class="cfoot">
                  <span class="row" style="gap:8px"><span class="dot" role="img" aria-label="Veg"></span><span class="price"><?= e($it['price']) ?></span></span>
                  <a class="btn btn-y btn-sm" href="<?= e($s['zomato_order_url'] ?? '#') ?>" target="_blank" rel="noopener">Order Now</a>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
