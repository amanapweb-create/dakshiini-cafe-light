<?php
$pageSlug = 'home';
require_once __DIR__ . '/includes/header.php';

$slides = $pdo->query("SELECT * FROM hero_slides WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$cats   = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM menu_items m WHERE m.category_id = c.id AND m.is_available = 1) AS item_count FROM menu_categories c ORDER BY c.sort_order ASC, c.id ASC")->fetchAll();
$favs   = $pdo->query("SELECT * FROM menu_items WHERE is_favourite = 1 AND is_available = 1 ORDER BY sort_order ASC, id ASC LIMIT 6")->fetchAll();
$reels  = $pdo->query("SELECT * FROM gallery_items WHERE type = 'reel' ORDER BY sort_order ASC, id DESC LIMIT 6")->fetchAll();
$revs   = $pdo->query("SELECT * FROM reviews WHERE is_active = 1 ORDER BY id DESC LIMIT 3")->fetchAll();
$posts  = $pdo->query("SELECT * FROM blog_posts WHERE is_published = 1 ORDER BY published_date DESC, id DESC LIMIT 3")->fetchAll();
?>

<section class="hero" aria-roledescription="carousel" aria-label="Featured">
  <div class="slides">
    <?php foreach ($slides as $i => $sl): ?>
      <article class="slide <?= $i === 0 ? 'on' : '' ?>">
        <div class="slide-txt">
          <?php if ($sl['tag']): ?><span class="tag"><?= e($sl['tag']) ?></span><?php endif; ?>
          <<?= $i === 0 ? 'h1' : 'div' ?> class="h1">
            <?= e($sl['heading_main']) ?>
            <?php if ($sl['heading_script']): ?><span class="sc"><?= e($sl['heading_script']) ?></span><?php endif; ?>
            <?= e($sl['heading_end']) ?>
          </<?= $i === 0 ? 'h1' : 'div' ?>>
          <p><?= e($sl['description']) ?></p>
          <div class="row">
            <?php if ($sl['btn1_text']): ?><a class="btn btn-y" href="<?= e($sl['btn1_url']) ?>"><?= e($sl['btn1_text']) ?></a><?php endif; ?>
            <?php if ($sl['btn2_text']): ?><a class="btn btn-o" href="<?= e($sl['btn2_url']) ?>"><?= e($sl['btn2_text']) ?></a><?php endif; ?>
          </div>
          <?php if ($i === 0): ?>
            <div class="facts"><span><span class="dot"></span> 100% Pure Veg</span><span><?= e($s['price_range'] ?? '₹200–400') ?> per person</span><span><?= e($s['timings'] ?? 'Open 7 AM to 12:30 AM') ?></span></div>
          <?php endif; ?>
        </div>
        <div class="slide-img"><img src="<?= e($sl['image']) ?>" alt="<?= e($sl['heading_main']) ?>" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>></div>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="dots"></div>
</section>

<div class="ticker" aria-label="Highlights"><div class="ticker-track"><span>Authentic South Indian Cuisine</span><span>Prepared in Pure Ghee</span><span>100% Pure Veg</span><span>Dosai · Idli · Vada · Uttapam</span><span>Aromatic Filter Coffee</span><span>Dine in at Sector 18, Noida</span><span>Now on Zomato &amp; Swiggy</span><span>Reserve a table: <?= e($s['phone_display'] ?? '091032 11881') ?></span></div></div>

<section class="sec kolam"><div class="wrap two">
  <div class="stack"><div class="seal">Pure Ghee<br>Pure Veg</div><div class="frame"><img src="img/interior-2.webp" alt="Inside The Dakshiini Cafe" loading="lazy"></div><div class="frame b"><img src="img/d-podi-idli.webp" alt="Ghee podi idli plate" loading="lazy"></div></div>
  <div class="prose"><span class="eyebrow">Vanakkam, Noida</span><h2>South Indian Food, the Way It Is Made Down South</h2>
    <p>The Dakshiini Cafe is a pure vegetarian South Indian restaurant in the heart of Noida, on Main Market Road in Sector 18. We cook with recipes from South India and prepare our food in pure ghee.</p>
    <p>Come in for idli, dosai, vada, paniyaram, uttapam, rice bowls, meals, pongal, payasam and Malabar parotta with kurma. Finish with a filter coffee.</p>
    <div class="row"><a class="btn btn-d" href="about.php">Our Story</a><a class="link" href="contact.php">Plan your visit</a></div></div>
</div></section>

<?php if ($cats): ?>
<div class="band" aria-hidden="true"></div>
<section class="sec alt"><div class="wrap">
  <div class="sec-head center"><span class="eyebrow">Aaj kya khaoge?</span><h2>Explore Our Menu</h2><p class="lede">Pick where you want to start.</p></div>
  <div class="tiles">
    <?php foreach ($cats as $c): ?>
      <a class="tile" href="menu.php#<?= e($c['slug']) ?>"><img src="<?= e($c['banner_image'] ?: 'img/d-ghee-roast.webp') ?>" alt="<?= e($c['name']) ?>" loading="lazy" width="400" height="400"><span><?= e($c['name']) ?><small><?= (int)$c['item_count'] ?> items</small></span></a>
    <?php endforeach; ?>
    <a class="tile go" href="menu.php"><span>See the Full Menu<small>All items →</small></span></a>
  </div>
</div></section>
<div class="band flip" aria-hidden="true"></div>
<?php endif; ?>

<?php if ($favs): ?>
<section class="sec kolam"><div class="wrap">
  <div class="split"><div class="sec-head"><span class="eyebrow">Most loved</span><h2>Our Dakshiini Favourites</h2><p class="lede">The plates our regulars order again and again.</p></div><a class="btn btn-d" href="menu.php">See Full Menu</a></div>
  <div class="grid3">
    <?php foreach ($favs as $f): ?>
      <article class="cardx">
        <div class="pic"><img src="<?= e($f['image']) ?>" alt="<?= e($f['name']) ?>" loading="lazy" width="600" height="450"><?php if ($f['badge']): ?><span class="best"><?= e($f['badge']) ?></span><?php endif; ?></div>
        <div class="cbody"><h3><?= e($f['name']) ?></h3><p><?= e($f['description']) ?></p>
          <div class="cfoot"><span class="row" style="gap:8px"><span class="dot" role="img" aria-label="Veg"></span><span class="price"><?= e($f['price']) ?></span></span><a class="btn btn-y btn-sm" href="<?= e($s['zomato_order_url'] ?? '#') ?>" target="_blank" rel="noopener">Order Now</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($reels): ?>
<section class="sec"><div class="wrap">
  <div class="sec-head"><span class="eyebrow">Watch &amp; crave</span><h2>See the Dakshiini Experience</h2><p class="lede">Our latest reels. Tap one to watch it on Instagram.</p></div>
  <div class="vids">
    <?php foreach ($reels as $i => $rl): ?>
      <a class="vid" href="<?= e($rl['reel_url']) ?>" target="_blank" rel="noopener"><img src="<?= e($rl['image']) ?>" alt="<?= e($rl['title']) ?>" loading="lazy"><span class="play" aria-hidden="true"></span><div class="vid-cap"><small>Reel <?= $i + 1 ?> · Instagram</small><?= e($rl['title']) ?></div></a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($revs): ?>
<section class="sec alt"><div class="wrap">
  <div class="split"><div class="sec-head"><span class="eyebrow">Guest love</span><h2>Loved by Our Guests</h2></div><a class="btn btn-d" href="<?= e($s['zomato_book_url'] ?? '#') ?>" target="_blank" rel="noopener">Read Reviews on Zomato</a></div>
  <div class="grid3 one">
    <?php foreach ($revs as $rv): ?>
      <div class="rev"><span class="stars" aria-hidden="true"><?= str_repeat('★', (int)$rv['rating']) ?></span><p><?= e($rv['content']) ?></p><b><?= e($rv['author']) ?> · <?= e($rv['source']) ?></b></div>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($posts): ?>
<section class="sec"><div class="wrap">
  <div class="split"><div class="sec-head"><span class="eyebrow">From the blog</span><h2>Stories from Our Kitchen</h2></div><a class="btn btn-d" href="blog/index.php">All Articles</a></div>
  <div class="grid3 one">
    <?php foreach ($posts as $bp): ?>
      <a class="cardx" href="blog/post.php?slug=<?= urlencode($bp['slug']) ?>">
        <div class="pic"><img src="<?= e($bp['cover_image']) ?>" alt="<?= e($bp['title']) ?>" loading="lazy" width="600" height="450"></div>
        <div class="cbody"><span class="meta"><?= e($bp['category']) ?> · <?= e($bp['read_time']) ?></span><h3><?= e($bp['title']) ?></h3><p><?= e($bp['excerpt']) ?></p><span class="link" style="align-self:flex-start;margin-top:6px">Read more</span></div>
      </a>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<section class="sec cta"><div class="wrap">
  <div style="display:flex;flex-direction:column;gap:20px;min-width:0">
    <h2>Craving Something <em>Dakshiini?</em></h2>
    <p style="font-size:1.15rem;font-weight:600">Hot dosai and filter coffee are one click, or one short walk, away.</p>
    <div class="cta-opts">
      <a href="<?= e($s['zomato_order_url'] ?? '#') ?>" target="_blank" rel="noopener"><small>Order online</small><b>Zomato</b></a>
      <a href="<?= e($s['swiggy_order_url'] ?? '#') ?>" target="_blank" rel="noopener"><small>Order online</small><b>Swiggy</b></a>
      <a href="<?= e($s['zomato_book_url'] ?? '#') ?>" target="_blank" rel="noopener"><small>Dine in</small><b>Reserve a Table</b></a>
      <a href="tel:<?= e($s['phone_link'] ?? '+919103211881') ?>"><small>Call us</small><b><?= e($s['phone_display'] ?? '091032 11881') ?></b></a>
    </div>
  </div>
  <div class="cta-pic"><img src="img/d-podi-idli.webp" alt="Ghee podi idli plate" loading="lazy" width="400" height="400"></div>
</div></section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
