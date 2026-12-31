<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action =$_POST['action'] ?? '';

    if ($action === 'add') {
        $type     = ($_POST['type'] ?? 'photo') === 'reel' ? 'reel' : 'photo';
        $category = trim($_POST['category'] ?? 'food');
        $title    = trim($_POST['title'] ?? '');
        $reelUrl  = trim($_POST['reel_url'] ?? '');
        $sort     = (int)($_POST['sort_order'] ?? 0);
        $imgPath  = trim($_POST['existing_image'] ?? '');

        if (!empty($_FILES['image_file']['name'])) {
            $up = upload_safe_image($_FILES['image_file'], __DIR__ . '/../img/');
            if (isset($up['error'])) {
                $err =$up['error'];
            } else {
                $imgPath =$up['path'];
            }
        }

        if (!$err &&$imgPath) {
            $stmt =$pdo->prepare("INSERT INTO gallery_items (type, category, title, image, reel_url, sort_order) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$type,$category, $title,$imgPath, $reelUrl,$sort]);
            $msg = ucfirst($type) . ' added to gallery.';
        } elseif (!$err) {$err = 'Please upload an image or enter an existing image path.';
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {$pdo->prepare("DELETE FROM gallery_items WHERE id = ?")->execute([$id]);$msg = 'Gallery item deleted.';
        }
    }
}

$items =$pdo->query("SELECT * FROM gallery_items ORDER BY type ASC, sort_order ASC, id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Gallery &amp; Reels | The Dakshiini Cafe Admin</title>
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
  input,select{width:100%;padding:9px 11px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button.del{background:#B5332A;margin:0;padding:6px 12px;font-size:.82rem}
  .gal-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px}
  .gal-card{background:#fff;border:1px solid #E4D3B8;border-radius:10px;overflow:hidden;display:flex;flex-direction:column}
  .gal-card img{width:100%;height:130px;object-fit:cover}
  .gal-body{padding:10px;display:flex;flex-direction:column;gap:6px;flex:1;font-size:.85rem}
</style>
</head>
<body>
<header>
  <h1>Gallery &amp; Reels</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>

  <form class="card" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <h2 style="margin:0 0 8px;font-size:1.1rem">Add Photo or Instagram Reel</h2>
    <div class="row">
      <div>
        <label>Type</label>
        <select name="type">
          <option value="photo">Photo</option>
          <option value="reel">Instagram Reel</option>
        </select>
      </div>
      <div>
        <label>Category</label>
        <select name="category">
          <option value="food">Food</option>
          <option value="cafe">The Cafe</option>
          <option value="culture">South India</option>
        </select>
      </div>
    </div>
    <div class="row">
      <div><label>Title / Alt Text</label><input name="title" placeholder="Ghee roast dosai on a banana leaf"></div>
      <div><label>Sort Order</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <label>Reel URL (only for Instagram Reels)</label>
    <input name="reel_url" placeholder="https://www.instagram.com/reel/...">
    <div class="row">
      <div><label>Upload Image / Cover</label><input name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
      <div><label>OR Existing Image Path</label><input name="existing_image" placeholder="img/d-ghee-roast.webp"></div>
    </div>
    <button type="submit">Add to Gallery</button>
  </form>

  <div class="card">
    <h2 style="margin:0 0 12px;font-size:1.1rem">All Items (<?= count($items) ?>)</h2>
    <div class="gal-grid">
      <?php foreach ($items as$it): ?>
        <div class="gal-card">
          <img src="../<?= e($it['image']) ?>" alt="">
          <div class="gal-body">
            <strong><?= e($it['title'] ?: 'Untitled') ?></strong>
            <span style="color:#6B5A4C"><?= e(strtoupper($it['type'])) ?> · <?= e($it['category']) ?></span>
            <form method="post" onsubmit="return confirm('Delete this item?');" style="margin-top:auto">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button class="del" type="submit">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
</body>
</html>
