<?php
$pageSlug = 'faq';
require_once __DIR__ . '/includes/header.php';

$faqs = $pdo->query("SELECT * FROM faqs ORDER BY section ASC, sort_order ASC, id ASC")->fetchAll();
$grouped = [];
foreach ($faqs as $f) {
    $grouped[$f['section']][] = $f;
}
?>

<section class="page-head">
  <div class="wrap">
    <span class="eyebrow">Good to know</span>
    <h1>Frequently Asked Questions</h1>
    <p class="lede">Quick answers about visiting us, our menu, and ordering online.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap" style="max-width:820px">
    <?php foreach ($grouped as $section => $list): ?>
      <h2 style="margin:28px 0 14px"><?= e($section) ?></h2>
      <?php foreach ($list as $item): ?>
        <details style="background:#FFFBF3;border:1px solid #E4D3B8;border-radius:12px;padding:14px 18px;margin-bottom:10px">
          <summary style="font-weight:700;cursor:pointer"><?= e($item['question']) ?></summary>
          <p style="margin:10px 0 0;color:#6B5A4C"><?= e($item['answer']) ?></p>
        </details>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
