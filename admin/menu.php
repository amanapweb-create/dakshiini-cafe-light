<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    // Add Category
    if ($action === 'add_cat') {
        $slug = strtolower(preg_replace('/[^a-z0-9-]+/', '-', trim($_POST['slug'] ?? '')));
        $name = trim($_POST['name'] ?? '');
        $sub  = trim($_POST['subtitle'] ?? '');
        $ord  = (int)($_POST['sort_order'] ?? 0);
        if ($slug && $name) {
            $stmt = $pdo->prepare("INSERT INTO menu_categories (slug, name, subtitle, sort_order) VALUES (?,?,?,?)");
            $stmt->execute([$slug, $name, $sub, $ord]);
            $msg = 'Category added.';
        }
    }

    // Add Menu Item
    if ($action === 'add_item') {
        $catId   = (int)($_POST['category_id'] ?? 0);
        $name    = trim($_POST['name'] ?? '');
        $desc    = trim($_POST['description'] ?? '');
        $price   = trim($_POST['price'] ?? 'Price on Zomato');
        $badge   = trim($_POST['badge'] ?? '');
        $isBest  = isset($_POST['is_bestseller']) ? 1 : 0;
        $isFav   = isset($_POST['is_favourite']) ? 1 : 0;
        $imgPath = trim($_POST['existing_image'] ?? 'img/logo-mark.webp');

        if (!empty($_FILES['image_file']['name'])) {
            $up = upload_safe_image($_FILES['image_file'], __DIR__ . '/../img/');
            if (isset($up['error'])) {
                $err = $up['error'];
            } else {
                $imgPath = $up['path'];
            }
        }

        if (!$err && $catId > 0 && $name) {
            $stmt = $pdo->prepare("INSERT INTO menu_items (category_id, name, description, price, badge, image, is_bestseller, is_favourite) VALUES (?,?,?,?,?,?,?,?)");
            $stmt->execute([$catId, $name, $desc, $price, $badge, $imgPath, $isBest, $isFav]);
            $msg = 'Menu item added.';
        }
    }

    // Delete Item
    if ($action === 'delete_item') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM menu_items WHERE id = ?")->execute([$id]);
            $msg = 'Menu item deleted.';
        }
    }
}

$cats = $pdo->query("SELECT * FROM menu_categories ORDER BY sort_order ASC, id ASC")->fetchAll();
$items = $pdo->query("SELECT m.*, c.name AS cat_name FROM menu_items m JOIN menu_categories c ON c.id = m.category_id ORDER BY c.sort_order ASC, m.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Menu Manager | The Dakshiini Cafe Admin</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.1rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600;margin-left:14px}
  .wrap{max-width:1000px;margin:0 auto;padding:24px 20px}
  .msg{background:#E6F4EA;color:#1F6E32;border:1px solid #B7DFC0;padding:10px 14px;border-radius:10px;margin-bottom:16px}
  .err{background:#FDECEC;color:#8E1C1C;border:1px solid #F5C2C2;padding:10px 14px;border-radius:10px;margin-bottom:16px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:20px;margin-bottom:18px}
  label{display:block;font-weight:600;font-size:.84rem;margin:10px 0 4px}
  input,select,textarea{width:100%;padding:9px 11px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  .chk{display:flex;gap:18px;margin-top:12px;font-size:.9rem;font-weight:600}
  .chk label{display:flex;align-items:center;gap:6px;margin:0}
  .chk input{width:auto}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button.del{background:#B5332A;margin:0;padding:6px 12px;font-size:.82rem}
  table{width:100%;border-collapse:collapse;font-size:.9rem}
  th,td{padding:10px 8px;border-bottom:1px solid #E4D3B8;text-align:left}
  .tbl-wrap{overflow-x:auto}
</style>
</head>
<body>
<header>
  <h1>Menu Manager</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="err"><?= e($err) ?></div><?php endif; ?>

  <form class="card" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add_cat">
    <h2 style="margin:0 0 8px;font-size:1.1rem">1. Add Menu Category</h2>
    <div class="row">
      <div><label>Name *</label><input name="name" required placeholder="Classic Dosai"></div>
      <div><label>Slug *</label><input name="slug" required placeholder="classic-dosai"></div>
    </div>
    <div class="row">
      <div><label>Subtitle</label><input name="subtitle" placeholder="Thin, crisp Tamil Nadu style dosai..."></div>
      <div><label>Sort Order</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <button type="submit">Add Category</button>
  </form>

  <form class="card" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add_item">
    <h2 style="margin:0 0 8px;font-size:1.1rem">2. Add Menu Item</h2>
    <div class="row">
      <div>
        <label>Category *</label>
        <select name="category_id" required>
          <option value="">-- Select Category --</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Item Name *</label><input name="name" required placeholder="Classic Ghee Roast Dosai"></div>
    </div>
    <label>Short Description</label><input name="description" placeholder="Long, paper-crisp dosai roasted in pure ghee.">
    <div class="row">
      <div><label>Price</label><input name="price" value="₹230" placeholder="₹230 or Price on Zomato"></div>
      <div><label>Badge (optional)</label><input name="badge" placeholder="Bestseller / Favourite / Must try"></div>
    </div>
    <div class="row">
      <div><label>Upload Image (JPG/PNG/WEBP)</label><input name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp"></div>
      <div><label>OR Existing Image Path</label><input name="existing_image" value="img/logo-mark.webp"></div>
    </div>
    <div class="chk">
      <label><input type="checkbox" name="is_bestseller"> Bestseller</label>
      <label><input type="checkbox" name="is_favourite"> Show in Home Favourites</label>
    </div>
    <button type="submit">Add Menu Item</button>
  </form>

  <div class="card tbl-wrap">
    <h2 style="margin:0 0 10px;font-size:1.1rem">All Menu Items (<?= count($items) ?>)</h2>
    <table>
      <tr><th>Category</th><th>Item</th><th>Price</th><th>Badge</th><th>Action</th></tr>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= e($it['cat_name']) ?></td>
          <td><strong><?= e($it['name']) ?></strong></td>
          <td><?= e($it['price']) ?></td>
          <td><?= e($it['badge']) ?></td>
          <td>
            <form method="post" onsubmit="return confirm('Delete this item?');">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="delete_item">
              <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
              <button class="del" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
