<?php
/**
 * SEO 优化配置示例
 * 展示如何在各个页面中集成 SEO 优化
 */

// 在页面中集成 SEO 优化的示例代码：

/*
// 1. 在页面顶部引入 SeoHelper
require_once __DIR__ . '/../includes/SeoHelper.php';

// 2. 在 <head> 部分动态生成 SEO 标签
if ($article) {
    // 动态优化标题（不修改数据库）
    $seoTitle = SeoHelper::renderTitle($article['title']);
    
    // 动态优化描述（不修改数据库）
    $seoDescription = SeoHelper::renderDescription(
        $article['summary'] ?? '', 
        $article['title'], 
        $article['content'] ?? ''
    );
    
    // 生成关键词
    $seoKeywords = SeoHelper::generateKeywords($article['title'], $categories);
}

// 3. 在 HTML 中使用
echo '<title>' . htmlspecialchars($seoTitle) . ' - ' . SITE_NAME . '</title>';
echo '<meta name="description" content="' . htmlspecialchars($seoDescription) . '">';
echo '<meta name="keywords" content="' . htmlspecialchars($seoKeywords) . '">';
*/

// SEO 优化最佳实践：
// 1. 标题长度：50-60 个字符
// 2. 描述长度：150-160 个字符
// 3. 关键词：5-15 个相关关键词
// 4. 所有优化都在渲染时动态进行，不修改数据库
// 5. 使用 canonical 标签避免重复内容
// 6. 添加结构化数据（Schema.org）

echo "SEO 优化集成指南\n";
echo "================\n";
echo "1. 在需要 SEO 优化的页面引入 SeoHelper.php\n";
echo "2. 使用 SeoHelper::renderTitle() 优化标题\n";
echo "3. 使用 SeoHelper::renderDescription() 优化描述\n";
echo "4. 使用 SeoHelper::generateKeywords() 生成关键词\n";
echo "5. 访问 /pages/seo-optimizer.php 查看 SEO 问题报告\n";
