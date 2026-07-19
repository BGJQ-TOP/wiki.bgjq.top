<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/helpers.php';

$urls = [
    SITE_URL . '/',
    SITE_URL . '/pages/all.php'
];

echo "IndexNow 定时提交脚本\n";
echo "=====================\n";
echo "提交 URLs:\n";
foreach ($urls as $url) {
    echo "  - $url\n";
}

$result = indexNow($urls);

if ($result) {
    echo "\n提交成功！\n";
    error_log('[IndexNow Cron] 定时提交成功 - ' . implode(', ', $urls));
} else {
    echo "\n提交完成\n";
}
