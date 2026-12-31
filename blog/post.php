<?php
$slug = trim($_GET['slug'] ?? '');
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

$stmt = $pdo->prepare("SELECT * FROM blog_posts WHERE slug = ? AND is_published = 1 LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    die('Post not found.');
}

$pageSlug    = 'blog';
$assetPrefix = '../';
$pageTitle   = $post['meta_title'] ?: $post['title'];
$pageDesc    = $post['meta_description'] ?: $post['excerpt'];
$ogImage     = $post['cover_image'];
$ogType      = 'article';
require_once __DIR__ . '/../includes/header.php';
?>

<article class="sec">
  <div class="wrap" style="max-width:780px">
    <span class="meta"><?= e($post['category']) ?> · <?= e($post['read_time']) ?> · <?= e($post['published_date']) ?></span>
    <h1 style="margin:8px 0 18px"><?= e($post['title']) ?></h1>
    <?php if ($post['cover_image']): ?>
      <img src="../<?= e($post['cover_image']) ?>" alt="<?= e($post['title']) ?>" style="width:100%;border-radius:14px;margin-bottom:24px">
    <?php endif; ?>
    <div class="prose">
      <?= $post['content_html'] ?>
    </div>
    <p style="margin-top:32px"><a class="btn btn-d" href="index.php">← Back to Blog</a></p>
  </div>
</article>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
