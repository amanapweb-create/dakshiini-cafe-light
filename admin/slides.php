<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
$err = '';

// Delete slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("DELETE FROM hero_slides WHERE id = ?")->execute([$id]);
        $msg = 'Slide deleted.';
    }
}

// Add new slide
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    verify_csrf();
    $tag     = trim($_POST['tag'] ?? '');
    $hMain   = trim($_POST['heading_main'] ?? '');
    $hScript = trim($_POST['heading_script'] ?? '');
    $hEnd    = trim($_POST['heading_end'] ?? '');
    $desc    = trim($_POST['description'] ?? '');
    $b1Txt   = trim($_POST['btn1_text'] ?? '');
    $b1Url   = trim($_POST['btn1_url'] ?? '');
    $b2Txt   = trim($_POST['btn2_text'] ?? '');
    $b2Url   = trim($_POST['btn2_url'] ?? '');
    $order   = (int)($_POST['sort_order'] ?? 0);
    $imgPath = trim($_POST['existing_image'] ?? '');

    if (!empty($_FILES['image_file']['name'])) {
        $up = upload_safe_image($_FILES['image_file'], __DIR__ . '/../img/');
        if (isset($up['error'])) {
            $err = $up['error'];
        } else {
            $imgPath = $up['path'];
        }
    }

    if (!$err && $hMain) {
        $stmt = $pdo->prepare("INSERT INTO hero_slides (tag, heading_main, heading_script, heading_end, description, btn1_text, btn1_url, btn2_text, btn2_url, image, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$tag, $hMain, $hScript, $hEnd, $desc, $b1Txt, $b1Url, $b2Txt, $b2Url, $imgPath, $order]);
        $msg = 'New slide added.';
    }
}

$slides = $pdo->query("SELECT * FROM hero_slides ORDER BY sort_order ASC, id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Hero Slides | The Dakshiini Cafe Admin</title>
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
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button.del{background:#B5332A;margin-top:0;padding:6px 14px;font-size:.85rem}
  .slide-item{display:flex;gap:14px;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid #E4D3B8;flex-wrap:wrap}
  .slide-item img{width:84px;height:60px;object-fit:cover;border-radius:8px}
</style>
</head>
<body>
<header>
  <h1>Hero Slides</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>

  <form class="card" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <h2 style="margin:0 0 10px;font-size:1.1rem">Add New Slide</h2>
    <div class="row">
      <div><label>Tag (small yellow badge)</label><input name="tag" placeholder="Sector 18 · Noida · Pure Veg"></div>
      <div><label>Sort Order</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <div class="row">
      <div><label>Heading Main *</label><input name="heading_main" required placeholder="Authentic"></div>
      <div><label>Heading Script (colored)</label><input name="heading_script" placeholder="South Indian"></div>
    </div>
    <label>Heading End</label><input name="heading_end" placeholder="Restaurant in Noida">
    <label>Description</label><textarea name="description"></textarea>
    <div class="row">
      <div><label>Button 1 Text</label><input name="btn1_text" placeholder="Order Now"></div>
      <div><label>Button 1 URL</label><input name="btn1_url" placeholder="order-online.php"></div>
    </div>
    <div class="row">
      <div><label>Button 2 Text</label><input name="btn2_text" placeholder="View Menu"></div>
      <div><label>Button 2 URL</label><input name="btn2_url" placeholder="menu.php"></div>
    </div>
    <div class="row">
      <div><label>Upload New Image (JPG/PNG/WEBP)</label><input name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
      <div><label>OR Existing Image Path</label><input name="existing_image" placeholder="img/d-ghee-roast.webp"></div>
    </div>
    <button type="submit">Add Slide</button>
  </form>

  <div class="card">
    <h2 style="margin:0 0 10px;font-size:1.1rem">Existing Slides</h2>
    <?php if (!$slides): ?>
      <p style="color:#6B5A4C">No slides yet.</p>
    <?php else: ?>
      <?php foreach ($slides as $s): ?>
        <div class="slide-item">
          <div style="display:flex;gap:12px;align-items:center">
            <?php if ($s['image']): ?><img src="../<?= e($s['image']) ?>" alt=""><?php endif; ?>
            <div>
              <strong><?= e($s['heading_main'] . ' ' . $s['heading_script'] . ' ' . $s['heading_end']) ?></strong><br>
              <small style="color:#6B5A4C"><?= e($s['tag']) ?> · Order: <?= (int)$s['sort_order'] ?></small>
            </div>
          </div>
          <form method="post" onsubmit="return confirm('Delete this slide?');">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
            <button class="del" type="submit">Delete</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
