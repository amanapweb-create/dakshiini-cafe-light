<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $title   = trim($_POST['title'] ?? '');
        $slug    = strtolower(preg_replace('/[^a-z0-9-]+/', '-', trim($_POST['slug'] ?? '')));
        $cat     = trim($_POST['category'] ?? '');
        $read    = trim($_POST['read_time'] ?? '4 min read');
        $excerpt = trim($_POST['excerpt'] ?? '');
        $body    = $_POST['content_html'] ?? '';
        $mTitle  = trim($_POST['meta_title'] ?? $title);
        $mDesc   = trim($_POST['meta_description'] ?? $excerpt);
        $pubDate = $_POST['published_date'] ?: date('Y-m-d');
        $feat    = isset($_POST['is_featured']) ? 1 : 0;
        $imgPath = trim($_POST['existing_image'] ?? 'img/d-ghee-roast.webp');

        if (!empty($_FILES['image_file']['name'])) {
            $up = upload_safe_image($_FILES['image_file'], __DIR__ . '/../img/');
            if (isset($up['error'])) {
                $err = $up['error'];
            } else {
                $imgPath = $up['path'];
            }
        }

        if (!$err && $title && $slug && $body) {
            $stmt = $pdo->prepare("INSERT INTO blog_posts (slug, category, read_time, title, excerpt, content_html, cover_image, meta_title, meta_description, is_featured, published_date) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$slug, $cat, $read, $title, $excerpt, $body, $imgPath, $mTitle, $mDesc, $feat, $pubDate]);
            $msg = 'Blog post published.';
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM blog_posts WHERE id = ?")->execute([$id]);
            $msg = 'Blog post deleted.';
        }
    }
}

$posts = $pdo->query("SELECT * FROM blog_posts ORDER BY published_date DESC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Blog Manager | The Dakshiini Cafe Admin</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.1rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600;margin-left:14px}
  .wrap{max-width:960px;margin:0 auto;padding:24px 20px}
  .msg{background:#E6F4EA;color:#1F6E32;border:1px solid #B7DFC0;padding:10px 14px;border-radius:10px;margin-bottom:16px}
  .err{background:#FDECEC;color:#8E1C1C;border:1px solid #F5C2C2;padding:10px 14px;border-radius:10px;margin-bottom:16px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:20px;margin-bottom:18px}
  label{display:block;font-weight:600;font-size:.84rem;margin:10px 0 4px}
  input,textarea{width:100%;padding:9px 11px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  textarea.big{min-height:180px}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button.del{background:#B5332A;margin:0;padding:6px 12px;font-size:.82rem}
  .post-item{display:flex;justify-content:space-between;align-items:center;padding:12px 0;border-bottom:1px solid #E4D3B8;gap:12px;flex-wrap:wrap}
</style>
</head>
<body>
<header>
  <h1>Blog Manager</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>

  <form class="card" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <h2 style="margin:0 0 8px;font-size:1.1rem">Write New Blog Post</h2>
    <div class="row">
      <div><label>Post Title *</label><input name="title" required></div>
      <div><label>URL Slug *</label><input name="slug" required placeholder="dosai-guide-noida"></div>
    </div>
    <div class="row">
      <div><label>Category</label><input name="category" placeholder="Dosai guide"></div>
      <div><label>Read Time</label><input name="read_time" value="4 min read"></div>
    </div>
    <label>Short Excerpt</label><textarea name="excerpt" rows="2"></textarea>
    <label>Full Content (HTML allowed for h2, p, ul, li, strong) *</label><textarea name="content_html" class="big" required></textarea>
    <div class="row">
      <div><label>Meta Title (SEO)</label><input name="meta_title"></div>
      <div><label>Published Date</label><input name="published_date" type="date" value="<?= date('Y-m-d') ?>"></div>
    </div>
    <label>Meta Description (SEO)</label><textarea name="meta_description" rows="2"></textarea>
    <div class="row">
      <div><label>Upload Cover Image</label><input name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
      <div><label>OR Existing Image Path</label><input name="existing_image" value="img/d-ghee-roast.webp"></div>
    </div>
    <label style="display:flex;align-items:center;gap:8px;margin-top:12px"><input type="checkbox" name="is_featured" style="width:auto"> Featured Post on Blog Page</label>
    <button type="submit">Publish Post</button>
  </form>

  <div class="card">
    <h2 style="margin:0 0 10px;font-size:1.1rem">Published Posts (<?= count($posts) ?>)</h2>
    <?php foreach ($posts as $p): ?>
      <div class="post-item">
        <div>
          <strong><?= e($p['title']) ?></strong><br>
          <small style="color:#6B5A4C"><?= e($p['category']) ?> · <?= e($p['published_date']) ?> · /blog/<?= e($p['slug']) ?></small>
        </div>
        <form method="post" onsubmit="return confirm('Delete this post?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="del" type="submit">Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
