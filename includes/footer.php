<?php
// includes/footer.php
$prefix = $assetPrefix ?? '';
$phoneDisp = $s['phone_display'] ?? '091032 11881';
$phoneLink = $s['phone_link'] ?? '+919103211881';
?>
</main>
<footer>
  <div class="wrap">
    <div class="foot">
      <div>
        <img class="foot-logo" src="<?= e($prefix) ?>img/logo.webp" alt="<?= e($siteName) ?>" width="150" height="126" loading="lazy">
        <p>Authentic South Indian cuisine in the heart of Noida. Dosai, idli, vada, uttapam, pongal and filter coffee, prepared in pure ghee.</p>
      </div>
      <div>
        <h3>Explore</h3>
        <ul>
          <li><a href="<?= e($prefix) ?>menu.php">Menu</a></li>
          <li><a href="<?= e($prefix) ?>about.php">About us</a></li>
          <li><a href="<?= e($prefix) ?>gallery.php">Gallery &amp; reels</a></li>
          <li><a href="<?= e($prefix) ?>blog/index.php">Blog</a></li>
          <li><a href="<?= e($prefix) ?>faq.php">FAQ</a></li>
        </ul>
      </div>
      <div>
        <h3>Order &amp; reserve</h3>
        <ul>
          <li><a href="<?= e($prefix) ?>order-online.php">Order online</a></li>
          <li><a href="<?= e($s['zomato_order_url'] ?? '#') ?>" target="_blank" rel="noopener">Zomato</a></li>
          <li><a href="<?= e($s['swiggy_order_url'] ?? '#') ?>" target="_blank" rel="noopener">Swiggy</a></li>
          <li><a href="<?= e($prefix) ?>contact.php">Reserve a table</a></li>
          <li><a href="<?= e($s['instagram_url'] ?? '#') ?>" target="_blank" rel="noopener">Instagram</a></li>
        </ul>
      </div>
      <div>
        <h3>Visit us</h3>
        <ul>
          <li><?= e($s['address'] ?? 'F-24, Main Market Road, F Block, Sector 18, Noida, Uttar Pradesh 201301') ?></li>
          <li><a href="tel:<?= e($phoneLink) ?>"><?= e($phoneDisp) ?></a></li>
          <li><a href="<?= e($s['maps_url'] ?? '#') ?>" target="_blank" rel="noopener">Get directions</a></li>
          <li><a href="<?= e($prefix) ?>privacy-policy.php">Privacy Policy</a></li>
          <li><a href="<?= e($prefix) ?>terms.php">Terms &amp; Conditions</a></li>
        </ul>
      </div>
    </div>
    <p class="disc"><b>Disclaimer:</b> <?= e($s['footer_disclaimer'] ?? '') ?><br>© <span data-year>2026</span> <?= e($siteName) ?>. All rights reserved.</p>
  </div>
</footer>
<div class="float">
  <a class="f-res" href="<?= e($s['zomato_book_url'] ?? '#') ?>" target="_blank" rel="noopener" aria-label="Reserve a table"><svg viewBox="0 0 24 24"><path d="M7 2v3H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2V2h-2v3H9V2zm12 8v9H5v-9z"/></svg><span>Reserve</span></a>
  <a class="f-call" href="tel:<?= e($phoneLink) ?>" aria-label="Call <?= e($siteName) ?> on <?= e($phoneDisp) ?>"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg><span>Call</span></a>
</div>
<script src="<?= e($prefix) ?>js/site.js" defer></script>
</body>
</html>
