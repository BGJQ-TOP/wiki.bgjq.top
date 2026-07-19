<?php
// 测试脚本 - 验证新创建的页面
require_once __DIR__ . '/includes/config.php';

echo "=== 邦国崛起百科页面测试 ===\n\n";

// 测试页面列表
$pages = [
    '知识共享协议' => '/license/',
    '用户编辑准则' => '/guidelines/', 
    '词条收录标准' => '/standards/',
    '免责声明' => '/disclaimer/',
    '常见问题' => '/faq/',
    '反馈渠道' => '/feedback/'
];

$baseUrl = SITE_URL;

echo "测试基础URL: $baseUrl\n";
echo "测试时间: " . date('Y-m-d H:i:s') . "\n\n";

foreach ($pages as $name => $path) {
    $url = $baseUrl . $path;
    echo "测试页面: $name\n";
    echo "URL: $url\n";
    
    // 检查文件是否存在
    $filePath = __DIR__ . '/pages/' . basename($path) . '.php';
    if (file_exists($filePath)) {
        echo "✓ 文件存在: $filePath\n";
    } else {
        echo "✗ 文件不存在: $filePath\n";
    }
    
    echo "---\n";
}

echo "\n=== NGINX配置检查 ===\n";

// 检查NGINX配置
$nginxConfig = __DIR__ . '/wiki.bgjq.top';
if (file_exists($nginxConfig)) {
    $configContent = file_get_contents($nginxConfig);
    
    // 检查是否包含新的路由规则
    if (strpos($configContent, 'location ~ ^/(license|guidelines|standards|disclaimer|faq|feedback)/?$') !== false) {
        echo "✓ NGINX美化URL配置正确\n";
    } else {
        echo "✗ NGINX美化URL配置缺失\n";
    }
    
    // 检查sitemap配置
    if (strpos($configContent, 'sitemap.xml') !== false) {
        echo "✓ sitemap配置存在\n";
    } else {
        echo "✗ sitemap配置缺失\n";
    }
} else {
    echo "✗ NGINX配置文件不存在\n";
}

echo "\n=== sitemap检查 ===\n";

// 检查sitemap
$sitemapPath = __DIR__ . '/sitemap.xml';
if (file_exists($sitemapPath)) {
    $sitemapContent = file_get_contents($sitemapPath);
    
    $sitemapPages = [
        '/license/',
        '/guidelines/',
        '/standards/',
        '/disclaimer/',
        '/faq/',
        '/feedback/'
    ];
    
    $missing = [];
    foreach ($sitemapPages as $page) {
        if (strpos($sitemapContent, $page) === false) {
            $missing[] = $page;
        }
    }
    
    if (empty($missing)) {
        echo "✓ 所有新页面都已添加到sitemap\n";
    } else {
        echo "✗ sitemap中缺少以下页面: " . implode(', ', $missing) . "\n";
    }
} else {
    echo "✗ sitemap文件不存在\n";
}

echo "\n=== 首页导航检查 ===\n";

// 检查首页导航
$indexPath = __DIR__ . '/index.php';
if (file_exists($indexPath)) {
    $indexContent = file_get_contents($indexPath);
    
    // 检查是否包含关于菜单
    if (strpos($indexContent, '关于页面下拉菜单') !== false) {
        echo "✓ 首页导航包含关于菜单\n";
    } else {
        echo "✗ 首页导航缺少关于菜单\n";
    }
    
    // 检查是否包含所有新页面链接
    $navLinks = [
        '/license/',
        '/guidelines/',
        '/standards/',
        '/disclaimer/',
        '/faq/',
        '/feedback/'
    ];
    
    $missingNav = [];
    foreach ($navLinks as $link) {
        if (strpos($indexContent, $link) === false) {
            $missingNav[] = $link;
        }
    }
    
    if (empty($missingNav)) {
        echo "✓ 首页导航包含所有新页面链接\n";
    } else {
        echo "✗ 首页导航缺少以下链接: " . implode(', ', $missingNav) . "\n";
    }
} else {
    echo "✗ 首页文件不存在\n";
}

echo "\n=== 测试完成 ===\n";
echo "请将NGINX配置文件上传到服务器并重启NGINX服务以使美化URL生效。\n";
?>