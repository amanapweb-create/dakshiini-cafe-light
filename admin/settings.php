<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $allowedKeys = [
        'site_name', 'phone_display', 'phone_link', 'address', 'timings', 'price_range',
        'zomato_order_url', 'zomato_book_url', 'swiggy_order_url', 'swiggy_dineout_url',
        'eazydiner_url', 'district_url', 'instagram_url', 'maps_url', 'footer_disclaimer'
    ];
    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    foreach ($allowedKeys as $k) {
        if (isset($_POST[$k])) {
            $stmt->execute([$k, trim($_POST[$k])]);
        }
    }
    $msg = 'Site settings saved successfully.';
}

$s = get_settings($pdo);
$fields = [
    'site_name'          => 'Site Name',
    'phone_display'      => 'Phone (Display)',
    'phone_link'         => 'Phone (tel: link, e.g. +919103211881)',
    'address'            => 'Full Address',
    'timings'            => 'Opening Timings',
    'price_range'        => 'Price Range',
    'zomato_order_url'   => 'Zomato Order Link',
    'zomato_book_url'    => 'Zomato Reserve a Table Link',
    'swiggy_order_url'   => 'Swiggy Order Link',
    'swiggy_dineout_url' => 'Swiggy Dineout Link',
    'eazydiner_url'      => 'EazyDiner Link',
    'district_url'       => 'District Link',
    'instagram_url'      => 'Instagram Link',
    'maps_url'           => 'Google Maps Directions Link',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Site Settings | The Dakshiini Cafe Admin</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.1rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600;margin-left:14px}
  .wrap{max-width:860px;margin:0 auto;padding:24px 20px}
  .msg{background:#E6F4EA;color:#1F6E32;border:1px solid #B7DFC0;padding:10px 14px;border-radius:10px;margin-bottom:18px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:22px}
  label{display:block;font-weight:600;font-size:.86rem;margin:12px 0 4px}
  input,textarea{width:100%;padding:10px 12px;border:1px solid #E4D3B8;border-radius:8px;font:inherit;background:#fff}
  textarea{min-height:80px;resize:vertical}
  button{margin-top:18px;padding:12px 24px;border:0;border-radius:999px;background:#A6552A;color:#fff;font-weight:700;cursor:pointer}
  button:hover{background:#7F3F16}
</style>
</head>
<body>
<header>
  <h1>Site Settings</h1>
  <nav><a href="index.php">← Dashboard</a><a href="logout.php">Logout</a></nav>
</header>
<div class="wrap">
  <?php if ($msg): ?><div class="msg"><?= e($msg) ?></div><?php endif; ?>
  <form class="card" method="post">
    <?= csrf_field() ?>
    <?php foreach ($fields as $key => $label): ?>
      <label><?= e($label) ?></label>
      <input name="<?= e($key) ?>" value="<?= e($s[$key] ?? '') ?>">
    <?php endforeach; ?>
    <label>Footer Disclaimer</label>
    <textarea name="footer_disclaimer"><?= e($s['footer_disclaimer'] ?? '') ?></textarea>
    <button type="submit">Save Settings</button>
  </form>
</div>
</body>
</html>
