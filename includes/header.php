<?php
// includes/header.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/security.php';

$s = get_settings($pdo);
$seo = get_seo($pdo, $pageSlug ?? 'home');
$siteName = $s['site_name'] ?? 'The Dakshiini Cafe';
$prefix = $assetPrefix ?? ''; // blog/ folder ke liye '../' hoga
$activeNav = $pageSlug ?? 'home';
?>
<!DOCTYPE html>
<html lang="en-IN" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle ?? $seo['meta_title']) ?></title>
<meta name="description" content="<?= e($pageDesc ?? $seo['meta_description']) ?>">
<meta name="robots" content="<?= e($seo['robots'] ?? 'index,follow') ?>">
<?php if (!empty($seo['canonical_url'])): ?>
<link rel="canonical" href="<?= e($seo['canonical_url']) ?>">
<?php endif; ?>
<meta property="og:type" content="<?= e($ogType ?? 'website') ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($pageTitle ?? $seo['meta_title']) ?>">
<meta property="og:description" content="<?= e($pageDesc ?? $seo['meta_description']) ?>">
<meta property="og:image" content="<?= e($prefix . ($ogImage ?? $seo['og_image'] ?? 'img/d-ghee-roast.webp')) ?>">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#FFFBF3">
<link rel="icon" href="<?= e($prefix) ?>img/logo-mark.webp">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Mukta:wght@400;500;600;700;800&family=Kaushan+Script&display=swap">
<link rel="stylesheet" href="<?= e($prefix) ?>css/style.css">
<?= $extraHead ?? '' ?>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="top">
  <div class="wrap">
    <a class="brand" href="<?= e($prefix) ?>index.php" aria-label="<?= e($siteName) ?> home">
      <img src="<?= e($prefix) ?>img/logo-mark.webp" alt="<?= e($siteName) ?> logo" width="46" height="46">
      <span><small>THE</small>Dakshiini Cafe</span>
    </a>
    <button class="burger" aria-label="Menu" aria-expanded="false">☰</button>
    <nav class="nav" aria-label="Main">
      <a href="<?= e($prefix) ?>index.php" <?= $activeNav === 'home' ? 'aria-current="page"' : '' ?>>Home</a>
      <a href="<?= e($prefix) ?>menu.php" <?= $activeNav === 'menu' ? 'aria-current="page"' : '' ?>>Menu</a>
      <a href="<?= e($prefix) ?>about.php" <?= $activeNav === 'about' ? 'aria-current="page"' : '' ?>>About</a>
      <a href="<?= e($prefix) ?>gallery.php" <?= $activeNav === 'gallery' ? 'aria-current="page"' : '' ?>>Gallery</a>
      <a href="<?= e($prefix) ?>blog/index.php" <?= $activeNav === 'blog' ? 'aria-current="page"' : '' ?>>Blog</a>
      <a href="<?= e($prefix) ?>faq.php" <?= $activeNav === 'faq' ? 'aria-current="page"' : '' ?>>FAQ</a>
      <a href="<?= e($prefix) ?>contact.php" <?= $activeNav === 'contact' ? 'aria-current="page"' : '' ?>>Visit &amp; Reserve</a>
    </nav>
    <a class="btn btn-y btn-sm" href="<?= e($prefix) ?>order-online.php">Order Now</a>
  </div>
</header>
<main id="main">
