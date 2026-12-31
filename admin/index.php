<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';
require_admin();

$counts = [
    'slides'  => $pdo->query("SELECT COUNT(*) FROM hero_slides")->fetchColumn(),
    'items'   => $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn(),
    'blogs'   => $pdo->query("SELECT COUNT(*) FROM blog_posts")->fetchColumn(),
    'gallery' => $pdo->query("SELECT COUNT(*) FROM gallery_items")->fetchColumn(),
    'faqs'    => $pdo->query("SELECT COUNT(*) FROM faqs")->fetchColumn(),
    'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Dashboard | The Dakshiini Cafe</title>
<style>
  *{box-sizing:border-box}
  body{margin:0;background:#F7EFDF;font-family:system-ui,-apple-system,sans-serif;color:#2A1D14}
  header{background:#2F1D12;color:#fff;padding:14px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px}
  header h1{margin:0;font-size:1.15rem}
  header nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap;font-size:.9rem}
  header a{color:#FFE3B0;text-decoration:none;font-weight:600}
  .wrap{max-width:1100px;margin:0 auto;padding:28px 20px}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-top:20px}
  .card{background:#FFFBF3;border:1px solid #E4D3B8;border-radius:14px;padding:20px;text-decoration:none;color:inherit;display:flex;flex-direction:column;gap:6px;transition:transform .15s}
  .card:hover{transform:translateY(-2px);border-color:#A6552A}
  .card b{font-size:1.8rem;color:#A6552A}
  .card span{font-weight:700}
  .card small{color:#6B5A4C}
</style>
</head>
<body>
<header>
  <h1>The Dakshiini Cafe — Admin</h1>
  <nav>
    <a href="../index.php" target="_blank">View Site ↗</a>
    <span>Hi, <?= e($_SESSION['admin_user']) ?></span>
    <a href="logout.php">Logout</a>
  </nav>
</header>
<div class="wrap">
  <h2 style="margin:0 0 6px">Manage Website</h2>
  <p style="margin:0;color:#6B5A4C">Select a section below to add, edit, or delete content.</p>

  <div class="grid">
    <a class="card" href="slides.php"><b><?= (int)$counts['slides'] ?></b><span>Hero Slides</span><small>Home page headings, images &amp; buttons</small></a>
    <a class="card" href="menu.php"><b><?= (int)$counts['items'] ?></b><span>Menu Items</span><small>Categories, prices, tags &amp; availability</small></a>
    <a class="card" href="blogs.php"><b><?= (int)$counts['blogs'] ?></b><span>Blog Posts</span><small>Articles with per-post SEO tags</small></a>
    <a class="card" href="gallery.php"><b><?= (int)$counts['gallery'] ?></b><span>Gallery &amp; Reels</span><small>Photos &amp; Instagram reel links</small></a>
    <a class="card" href="faqs.php"><b><?= (int)$counts['faqs'] ?></b><span>FAQs</span><small>Questions &amp; answers</small></a>
    <a class="card" href="reviews.php"><b><?= (int)$counts['reviews'] ?></b><span>Guest Reviews</span><small>Testimonials on Home page</small></a>
    <a class="card" href="seo.php"><b>8</b><span>SEO Meta Tags</span><small>Titles, descriptions &amp; OG images</small></a>
    <a class="card" href="settings.php"><b>⚙</b><span>Site Settings</span><small>Phone, address, Zomato/Swiggy links</small></a>
  </div>
</div>
</body>
</html>
