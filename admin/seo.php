<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $slug  = trim($_POST['page_slug'] ?? '');
    $title = trim($_POST['meta_title'] ?? '');
    $desc  = trim($_POST['meta_description'] ?? '');
    $canon = trim($_POST['canonical_url'] ?? '');
    $og    = trim($_POST['og_image'] ?? '');
    $rob   = trim($_POST['robots'] ?? 'index,follow');

    if ($slug && $title && $desc) {
        $stmt = $pdo->prepare("UPDATE page_seo SET meta_title = ?, meta_description = ?, canonical_url = ?, og_image = ?, robots = ? WHERE page_slug = ?");
        $stmt->execute([$title, $desc, $canon, $og, $rob, $slug]);
        $msg = "SEO updated for <strong>" . e($slug) . "</strong>.";
    }
}

$pages = $pdo->query("SELECT * FROM page_seo ORDER BY page_slug ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>SEO Meta Tags | The Dakshiini Cafe Admin</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.1rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600;margin-left:14px}
  .wrap{max-width:960px;margin:0 auto;padding:24px 20px}
  .msg{background:#E6F4EA;color:#1F6E32;border:1px solid #B7DFC0;padding:10px 14px;border-radius:10px;margin-bottom:18px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:20px;margin-bottom:16px}
  .card h2{margin:0 0 12px;font-size:1.1rem;text-transform:uppercase;color:#A6552A;letter-spacing:.05em}
  label{display:block;font-weight:600;font-size:.85rem;margin:10px 0 4px}
  input,textarea,select{width:100%;padding:9px 11px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  textarea{min-height:66px;resize:vertical}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button:hover{background:#7F3F16}
</style>
</head>
<body>
<header>
  <h1>SEO Meta Tags</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= $msg ?></div><?php endif; ?>
  <?php foreach ($pages as $p): ?>
    <form class="card" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="page_slug" value="<?= e($p['page_slug']) ?>">
      <h2>Page: <?= e($p['page_slug']) ?></h2>
      <label>Meta Title</label>
      <input name="meta_title" value="<?= e($p['meta_title']) ?>" required>
      <label>Meta Description</label>
      <textarea name="meta_description" required><?= e($p['meta_description']) ?></textarea>
      <div class="row">
        <div>
          <label>Canonical URL (optional)</label>
          <input name="canonical_url" value="<?= e($p['canonical_url'] ?? '') ?>">
        </div>
        <div>
          <label>OG Image Path</label>
          <input name="og_image" value="<?= e($p['og_image'] ?? '') ?>">
        </div>
      </div>
      <label>Robots</label>
      <select name="robots">
        <option value="index,follow" <?= ($p['robots'] ?? '') === 'index,follow' ? 'selected' : '' ?>>index,follow</option>
        <option value="noindex,follow" <?= ($p['robots'] ?? '') === 'noindex,follow' ? 'selected' : '' ?>>noindex,follow</option>
        <option value="noindex,nofollow" <?= ($p['robots'] ?? '') === 'noindex,nofollow' ? 'selected' : '' ?>>noindex,nofollow</option>
      </select>
      <button type="submit">Save SEO</button>
    </form>
  <?php endforeach; ?>
</div>
</body>
</html>
