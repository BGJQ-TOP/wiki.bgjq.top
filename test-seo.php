<?php
/**
 * SEO 优化测试脚本
 * 测试 SeoHelper 的功能
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/SeoHelper.php';

echo "<h1>SEO 优化测试</h1>\n";
echo "<hr>\n";

// 测试 1: 标题优化
echo "<h2>测试 1: 标题优化</h2>\n";
$testTitles = [
    '新手导引',  // 太短
    '进阶教程',  // 太短
    '这是一个非常非常长的标题超过了搜索引擎显示的最大长度限制需要被截断',  // 太长
    '邦国崛起玩家指南 - 完整的游戏攻略和详细说明',  // 合适
];

foreach ($testTitles as $title) {
    $optimized = SeoHelper::renderTitle($title);
    echo "<p><strong>原标题:</strong> {$title} (" . mb_strlen($title) . " 字符)</p>\n";
    echo "<p><strong>优化后:</strong> {$optimized} (" . mb_strlen($optimized) . " 字符)</p>\n";
    echo "<hr>\n";
}

// 测试 2: 描述优化
echo "<h2>测试 2: 描述优化</h2>\n";
$testDescriptions = [
    ['desc' => '新手入门', 'title' => '新手导引', 'content' => ''],
    ['desc' => '进阶教程', 'title' => '进阶教程', 'content' => ''],
    ['desc' => '', 'title' => '领土开拓', 'content' => '<p>这是关于领土开拓的详细内容，包括开拓策略、规划技巧等。</p>'],
    ['desc' => '这是一个很长的描述，超过了推荐的长度。邦国崛起百科是一个专注于我的世界、邦国崛起等内容的百科全书平台，提供丰富的知识内容。', 'title' => '测试', 'content' => ''],
];

foreach ($testDescriptions as $test) {
    $optimized = SeoHelper::renderDescription($test['desc'], $test['title'], $test['content']);
    $originalLength = mb_strlen($test['desc']);
    $optimizedLength = mb_strlen($optimized);
    echo "<p><strong>原描述:</strong> " . ($test['desc'] ?: '(空)') . " ({$originalLength} 字符)</p>\n";
    echo "<p><strong>优化后:</strong> {$optimized} ({$optimizedLength} 字符)</p>\n";
    echo "<hr>\n";
}

// 测试 3: 关键词生成
echo "<h2>测试 3: 关键词生成</h2>\n";
$testArticle = [
    'title' => '邦国崛起新手指南',
    'categories' => [
        ['name' => '邦国崛起'],
        ['name' => '玩家指南'],
    ]
];
$keywords = SeoHelper::generateKeywords($testArticle['title'], $testArticle['categories']);
echo "<p><strong>标题:</strong> {$testArticle['title']}</p>\n";
echo "<p><strong>关键词:</strong> {$keywords}</p>\n";
echo "<hr>\n";

// 测试 4: SEO 问题检查
echo "<h2>测试 4: SEO 问题检查</h2>\n";
$testArticles = [
    [
        'id' => 1,
        'title' => '新手导引',
        'summary' => '新手入门',
    ],
    [
        'id' => 2,
        'title' => '邦国崛起玩家指南 - 完整的游戏攻略和详细说明',
        'summary' => '本文详细介绍邦国崛起游戏的各个方面，包括新手导引、进阶教程、领土规划、玩家行为准则等内容。邦国崛起百科致力于为玩家提供最全面、最实用的游戏攻略。',
    ],
];

foreach ($testArticles as $article) {
    $issues = SeoHelper::checkSeoIssues($article);
    echo "<p><strong>文章:</strong> {$article['title']}</p>\n";
    if (empty($issues)) {
        echo "<p style='color: green;'>✓ 无 SEO 问题</p>\n";
    } else {
        echo "<ul>\n";
        foreach ($issues as $issue) {
            echo "<li style='color: orange;'>⚠ {$issue['message']}</li>\n";
            if (!empty($issue['suggested'])) {
                echo "<ul><li>建议：{$issue['suggested']}</li></ul>\n";
            }
        }
        echo "</ul>\n";
    }
    echo "<hr>\n";
}

echo "<h2>测试完成</h2>\n";
echo "<p>所有 SEO 优化功能测试完毕。</p>\n";
echo "<p><a href='/pages/seo-optimizer.php'>访问 SEO 优化工具（仅管理员）</a></p>\n";
echo "<p><a href='/SEO_OPTIMIZATION_SUMMARY.md'>查看 SEO 优化总结</a></p>\n";
?>
<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    h1 { color: #007bff; }
    h2 { color: #28a745; margin-top: 30px; }
    hr { margin: 20px 0; }
    p { margin: 10px 0; }
    ul { margin: 10px 0; }
    li { margin: 5px 0; }
</style>
