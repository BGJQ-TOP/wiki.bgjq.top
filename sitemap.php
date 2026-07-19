<?php
require_once __DIR__ . '/includes/Article.php';
require_once __DIR__ . '/includes/Category.php';
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=utf-8');

$articleModel = new Article();
$categoryModel = new Category();
$articles = $articleModel->getAll(1000, 0);
$categories = $categoryModel->getAll();

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

// 首页
echo '  <url>' . PHP_EOL;
echo '    <loc>' . SITE_URL . '/</loc>' . PHP_EOL;
echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
echo '    <changefreq>daily</changefreq>' . PHP_EOL;
echo '    <priority>1.0</priority>' . PHP_EOL;
echo '  </url>' . PHP_EOL;

// 所有条目页面
echo '  <url>' . PHP_EOL;
echo '    <loc>' . SITE_URL . '/pages/all.php</loc>' . PHP_EOL;
echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
echo '    <changefreq>daily</changefreq>' . PHP_EOL;
echo '    <priority>0.9</priority>' . PHP_EOL;
echo '  </url>' . PHP_EOL;

// 搜索页面（不包含在 sitemap 中，因为搜索结果页面不应该被索引）
// 分类页面
foreach ($categories as $category) {
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . SITE_URL . '/pages/all.php?category=' . urlencode($category['slug']) . '</loc>' . PHP_EOL;
    echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
    echo '    <priority>0.8</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

// 文章页面
foreach ($articles as $article) {
    $lastmod = !empty($article['updated_at']) ? date('Y-m-d', strtotime($article['updated_at'])) : date('Y-m-d');
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . SITE_URL . '/pages/view/' . urlencode($article['slug']) . '/</loc>' . PHP_EOL;
    echo '    <lastmod>' . htmlspecialchars($lastmod) . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
    echo '    <priority>0.6</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

// 关于页面（静态页面）
$staticPages = [
    '/license/',
    '/guidelines/',
    '/standards/',
    '/disclaimer/',
    '/faq/',
    '/feedback/',
];

foreach ($staticPages as $page) {
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . SITE_URL . '/pages' . $page . '</loc>' . PHP_EOL;
    echo '    <lastmod>' . date('Y-m-d') . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>monthly</changefreq>' . PHP_EOL;
    echo '    <priority>0.5</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

echo '</urlset>' . PHP_EOL;
