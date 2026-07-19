<?php
require_once __DIR__ . '/includes/Article.php';
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=utf-8');

$articleModel = new Article();
$articles = $articleModel->getAll(1000, 0);

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

echo '  <url>' . PHP_EOL;
echo '    <loc>' . SITE_URL . '/</loc>' . PHP_EOL;
echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
echo '    <changefreq>daily</changefreq>' . PHP_EOL;
echo '    <priority>1.0</priority>' . PHP_EOL;
echo '  </url>' . PHP_EOL;

echo '  <url>' . PHP_EOL;
echo '    <loc>' . SITE_URL . '/pages/all.php</loc>' . PHP_EOL;
echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
echo '    <changefreq>daily</changefreq>' . PHP_EOL;
echo '    <priority>0.8</priority>' . PHP_EOL;
echo '  </url>' . PHP_EOL;

foreach ($articles as $article) {
    $lastmod = !empty($article['updated_at']) ? date('Y-m-d', strtotime($article['updated_at'])) : date('Y-m-d');
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . SITE_URL . '/pages/view/' . urlencode($article['slug']) . '/</loc>' . PHP_EOL;
    echo '    <lastmod>' . $lastmod . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
    echo '    <priority>0.7</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

echo '</urlset>' . PHP_EOL;