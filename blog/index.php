<?php
$pageSlug = 'blog';
$assetPrefix = '../';
require_once __DIR__ . '/../includes/header.php';

$posts = $pdo->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_date DESC, id DESC")->fetchAll();
?>

<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">Stories &amp; Guides</span>
    <h1>Blog</h1>
    <p class="lede">Everything about South Indian food, dosai, filter coffee, and our kitchen.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="grid3">
      <?php foreach ($posts as $bp): ?>
        <a class="cardx" href="post.php?slug=<?= urlencode($bp['slug']) ?>">
          <div class="pic"><img src="../<?= e($bp['cover_image']) ?>" alt="<?= e($bp['title']) ?>" loading="lazy" width="600" height="450"></div>
          <div class="cbody">
            <span class="meta"><?= e($bp['category']) ?> · <?= e($bp['read_time']) ?></span>
            <h3><?= e($bp['title']) ?></h3>
            <p><?= e($bp['excerpt']) ?></p>
            <span class="link" style="align-self:flex-start;margin-top:6px">Read more</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
