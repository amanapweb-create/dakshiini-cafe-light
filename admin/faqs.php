<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $section = trim($_POST['section'] ?? 'Visiting us');
        $q       = trim($_POST['question'] ?? '');
        $a       = trim($_POST['answer'] ?? '');
        $sort    = (int)($_POST['sort_order'] ?? 0);
        if ($q && $a) {
            $stmt = $pdo->prepare("INSERT INTO faqs (section, question, answer, sort_order) VALUES (?,?,?,?)");
            $stmt->execute([$section, $q, $a, $sort]);
            $msg = 'FAQ added.';
        }
    }

    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $pdo->prepare("DELETE FROM faqs WHERE id = ?")->execute([$id]);
            $msg = 'FAQ deleted.';
        }
    }
}

$faqs = $pdo->query("SELECT * FROM faqs ORDER BY section ASC, sort_order ASC, id ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>FAQs | The Dakshiini Cafe Admin</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.1rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600;margin-left:14px}
  .wrap{max-width:900px;margin:0 auto;padding:24px 20px}
  .msg{background:#E6F4EA;color:#1F6E32;border:1px solid #B7DFC0;padding:10px 14px;border-radius:10px;margin-bottom:16px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:20px;margin-bottom:18px}
  label{display:block;font-weight:600;font-size:.84rem;margin:10px 0 4px}
  input,textarea,select{width:100%;padding:9px 11px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:640px){.row{grid-template-columns:1fr}}
  button{margin-top:14px;padding:10px 20px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button.del{background:#B5332A;margin:0;padding:6px 12px;font-size:.82rem}
  .faq-item{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid #E4D3B8;align-items:flex-start}
</style>
</head>
<body>
<header>
  <h1>FAQs Manager</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>

  <form class="card" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <h2 style="margin:0 0 8px;font-size:1.1rem">Add New FAQ</h2>
    <div class="row">
      <div>
        <label>Section</label>
        <select name="section">
          <option value="Visiting us">Visiting us</option>
          <option value="Food and menu">Food and menu</option>
          <option value="Ordering and payments">Ordering and payments</option>
        </select>
      </div>
      <div><label>Sort Order</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <label>Question *</label><input name="question" required>
    <label>Answer *</label><textarea name="answer" rows="3" required></textarea>
    <button type="submit">Add FAQ</button>
  </form>

  <div class="card">
    <h2 style="margin:0 0 10px;font-size:1.1rem">All FAQs (<?= count($faqs) ?>)</h2>
    <?php foreach ($faqs as $f): ?>
      <div class="faq-item">
        <div>
          <small style="color:#A6552A;font-weight:700"><?= e($f['section']) ?></small><br>
          <strong><?= e($f['question']) ?></strong>
          <p style="margin:4px 0 0;color:#6B5A4C;font-size:.9rem"><?= e($f['answer']) ?></p>
        </div>
        <form method="post" onsubmit="return confirm('Delete this FAQ?');">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$f['id'] ?>">
          <button class="del" type="submit">Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
