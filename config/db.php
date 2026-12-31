<?php
// config/db.php
$host = 'localhost';
$db   = 'dakshiini_cafe';
$user = 'root';      // Hosting pe apna DB username daalein
$pass = '';          // Hosting pe apna DB password daalein

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

// Helper: Fetch all site settings as key => value
function get_settings($pdo) {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
    $out = [];
    foreach ($stmt as $row) {
        $out[$row['setting_key']] = $row['setting_value'];
    }
    return $out;
}

// Helper: Fetch SEO tags for a specific page
function get_seo($pdo, $slug) {
    $stmt = $pdo->prepare("SELECT * FROM page_seo WHERE page_slug = ? LIMIT 1");
    $stmt->execute([$slug]);
    return $stmt->fetch() ?: [
        'meta_title' => 'The Dakshiini Cafe',
        'meta_description' => 'Pure veg South Indian restaurant in Sector 18, Noida.',
        'og_image' => 'img/d-ghee-roast.webp',
        'robots' => 'index,follow'
    ];
}
