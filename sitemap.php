<?php
include "config/config.php";

/* ============================
   CONFIG
============================ */
define('BASE_URL', rtrim(base_url, '/').'/');
define('CACHE_FILE', __DIR__ . '/sitemap.xml');
define('CACHE_TIME', 3600); // 1 hour cache

/* ============================
   Serve Cached Sitemap
============================ */
if (file_exists(CACHE_FILE) && (time() - filemtime(CACHE_FILE)) < CACHE_TIME) {
    header("Content-Type: application/xml; charset=utf-8");
    readfile(CACHE_FILE);
    exit;
}

/* ============================
   Start Buffer
============================ */
ob_start();
header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

/* ============================
   Helper Function
============================ */
function addUrl($loc, $lastmod, $priority = '0.8', $changefreq = 'weekly') {
    $loc = htmlspecialchars($loc, ENT_XML1, 'UTF-8');
    $lastmod = date('c', strtotime($lastmod)); // ISO 8601

    echo "<url>" . PHP_EOL;
    echo "<loc>{$loc}</loc>" . PHP_EOL;
    echo "<lastmod>{$lastmod}</lastmod>" . PHP_EOL;
    echo "<changefreq>{$changefreq}</changefreq>" . PHP_EOL;
    echo "<priority>{$priority}</priority>" . PHP_EOL;
    echo "</url>" . PHP_EOL;
}

/* ============================
   Static Pages (Important SEO)
============================ */
$staticPages = [
    '' => ['priority'=>'1.0','freq'=>'daily'], // homepage
    // 'about-us' => ['priority'=>'0.8','freq'=>'monthly'],
    // 'contact-us' => ['priority'=>'0.8','freq'=>'monthly'],
    // 'products' => ['priority'=>'0.9','freq'=>'weekly'],
    // 'blog' => ['priority'=>'0.9','freq'=>'weekly'],
    // 'gallery' => ['priority'=>'0.6','freq'=>'monthly'],
];

foreach ($staticPages as $slug => $seo) {
    addUrl(BASE_URL.$slug, date('Y-m-d H:i:s'), $seo['priority'], $seo['freq']);
}

/* ============================
   Meta Pages
============================ */
$result = mysqli_query($conn, "SELECT slug, created_at FROM meta_tags");
while($row = mysqli_fetch_assoc($result)){
    addUrl(BASE_URL.$row['slug'], $row['created_at'], '0.7', 'monthly');
}

/* ============================
   Categories
============================ */
$result = mysqli_query($conn, "SELECT slug, created_at FROM categories");
while($row = mysqli_fetch_assoc($result)){
    addUrl(BASE_URL.'products/'.$row['slug'], $row['created_at'], '0.8', 'weekly');
}

/* ============================
   Products
============================ */
$result = mysqli_query($conn, "SELECT slug, created_at FROM products");
while($row = mysqli_fetch_assoc($result)){
    addUrl(BASE_URL.'product/'.$row['slug'], $row['created_at'], '0.9', 'weekly');
}

/* ============================
   Blog Posts
============================ */
$result = mysqli_query($conn, "SELECT slug, date FROM post");
while($row = mysqli_fetch_assoc($result)){
    addUrl(BASE_URL.'blog/'.$row['slug'], $row['date'], '0.8', 'weekly');
}

/* ============================
   Blog Categories
============================ */
$result = mysqli_query($conn, "SELECT slug, created_at FROM post_categories");
while($row = mysqli_fetch_assoc($result)){
    addUrl(BASE_URL.'blog-category/'.$row['slug'], $row['created_at'], '0.6', 'monthly');
}

/* ============================
   End Sitemap
============================ */
echo '</urlset>' . PHP_EOL;

/* ============================
   Save Cache
============================ */
$xml = ob_get_clean();
file_put_contents(CACHE_FILE, $xml);

echo $xml;
exit;
