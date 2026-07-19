<?php
/**
 * SEO 批量优化工具
 * 用于批量优化所有文章的标题和描述
 * 访问方式：/pages/seo-optimizer.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/SeoHelper.php';

$userModel = new User();

// 检查管理员权限
if (!$userModel->isAdmin()) {
    header('Location: /');
    exit('无权访问');
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$message = '';

// 处理优化请求
if ($action === 'optimize' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $articleModel = new Article();
    $articles = $articleModel->getAll(1000);
    
    $optimizedCount = 0;
    $skippedCount = 0;
    $errors = [];
    
    foreach ($articles as $article) {
        try {
            $issues = SeoHelper::checkSeoIssues($article);
            
            if (empty($issues)) {
                $skippedCount++;
                continue;
            }
            
            // 准备更新数据
            $updateData = [];
            
            foreach ($issues as $issue) {
                if ($issue['field'] === 'title') {
                    // 标题优化需要谨慎，这里只记录不自动更新
                    $errors[] = "文章《{$article['title']}》标题需要优化（建议：{$issue['suggested']}）";
                } elseif ($issue['field'] === 'description') {
                    $updateData['summary'] = $issue['suggested'];
                }
            }
            
            // 如果有需要更新的描述
            if (!empty($updateData)) {
                $pdo = getDb();
                $stmt = $pdo->prepare("UPDATE articles SET summary = :summary WHERE id = :id");
                $stmt->execute([
                    ':summary' => $updateData['summary'],
                    ':id' => $article['id']
                ]);
                $optimizedCount++;
            }
        } catch (Exception $e) {
            $errors[] = "文章《{$article['title']}》优化失败：" . $e->getMessage();
        }
    }
    
    $message = "优化完成！成功优化 {$optimizedCount} 篇文章，跳过 {$skippedCount} 篇，" . count($errors) . " 篇文章需要手动调整标题。";
}

// 获取 SEO 问题报告
$seoReport = [];
if ($action === 'report' || empty($action)) {
    $articleModel = new Article();
    $articles = $articleModel->getAll(1000);
    
    foreach ($articles as $article) {
        $issues = SeoHelper::checkSeoIssues($article);
        if (!empty($issues)) {
            $seoReport[] = [
                'article' => $article,
                'issues' => $issues
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO 批量优化工具 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="/css/wiki.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .seo-report { margin: 20px 0; }
        .seo-issue { 
            background: #fff; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            padding: 15px; 
            margin-bottom: 15px;
        }
        .seo-issue.warning { border-left: 4px solid #ffc107; }
        .seo-issue.success { border-left: 4px solid #28a745; }
        .issue-title { font-weight: bold; margin-bottom: 10px; }
        .issue-detail { 
            background: #f8f9fa; 
            padding: 10px; 
            margin: 5px 0; 
            border-radius: 3px;
            font-size: 14px;
        }
        .issue-label { color: #666; font-size: 12px; }
        .issue-value { color: #333; margin: 5px 0; }
        .suggestion { 
            background: #e7f3ff; 
            padding: 10px; 
            border-radius: 3px;
            border-left: 3px solid #007bff;
        }
        .stats { 
            display: flex; 
            gap: 20px; 
            margin: 20px 0; 
        }
        .stat-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            flex: 1;
        }
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        .action-buttons {
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 4px;
            text-decoration: none;
            margin-right: 10px;
        }
        .btn-primary {
            background: #007bff;
            color: #fff;
        }
        .btn-success {
            background: #28a745;
            color: #fff;
        }
        .message {
            padding: 15px;
            border-radius: 4px;
            margin: 20px 0;
        }
        .message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="/" class="brand-link">
                    <img src="/images/BGJQ.webp" alt="邦国崛起" class="brand-icon">
                    <strong><?php echo SITE_NAME; ?></strong>
                </a>
            </div>
            <div class="navbar-menu">
                <div class="navbar-start">
                    <div class="navbar-item">
                        <a href="/">首页</a>
                    </div>
                    <div class="navbar-item">
                        <a href="/pages/admin.php">管理员面板</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="content-wrapper">
        <div class="container">
            <div class="breadcrumb">
                <a href="/">首页</a>
                <span>/</span>
                <a href="/pages/admin.php">管理员面板</a>
                <span>/</span>
                <span>SEO 优化工具</span>
            </div>

            <h1>SEO 批量优化工具</h1>
            
            <?php if ($message): ?>
                <div class="message success">
                    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($seoReport); ?></div>
                    <div class="stat-label">存在 SEO 问题的文章</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">
                        <?php 
                        $articleModel = new Article();
                        $allArticles = $articleModel->getAll(1000);
                        echo count($allArticles);
                        ?>
                    </div>
                    <div class="stat-label">总文章数</div>
                </div>
            </div>

            <div class="action-buttons">
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="action" value="optimize">
                    <button type="submit" class="btn btn-success" onclick="return confirm('确定要批量优化所有文章的 SEO 数据吗？（注意：只会优化描述，标题需要手动调整）')">
                        <i class="fas fa-magic"></i> 一键优化描述
                    </button>
                </form>
                <a href="?action=report" class="btn btn-primary">
                    <i class="fas fa-sync"></i> 刷新报告
                </a>
                <a href="/pages/admin.php" class="btn">
                    <i class="fas fa-arrow-left"></i> 返回管理面板
                </a>
            </div>

            <?php if (!empty($seoReport)): ?>
                <h2>SEO 问题报告</h2>
                <div class="seo-report">
                    <?php foreach ($seoReport as $report): ?>
                        <div class="seo-issue warning">
                            <div class="issue-title">
                                <i class="fas fa-exclamation-triangle"></i>
                                文章：<?php echo htmlspecialchars($report['article']['title']); ?>
                                <a href="/pages/view/<?php echo urlencode($report['article']['slug']); ?>" target="_blank" style="font-size: 12px; color: #007bff;">
                                    <i class="fas fa-external-link-alt"></i> 查看
                                </a>
                            </div>
                            
                            <?php foreach ($report['issues'] as $issue): ?>
                                <div class="issue-detail">
                                    <div class="issue-label"><?php echo htmlspecialchars($issue['message']); ?></div>
                                    
                                    <?php if (!empty($issue['current'])): ?>
                                        <div class="issue-value">
                                            <strong>当前:</strong> <?php echo htmlspecialchars(mb_substr($issue['current'], 0, 100)) . (mb_strlen($issue['current']) > 100 ? '...' : ''); ?>
                                            <span style="color: #999; font-size: 12px;">
                                                (长度：<?php echo mb_strlen($issue['current']); ?> 字符)
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($issue['suggested'])): ?>
                                        <div class="suggestion">
                                            <strong><i class="fas fa-lightbulb"></i> 建议:</strong>
                                            <?php echo htmlspecialchars(mb_substr($issue['suggested'], 0, 100)) . (mb_strlen($issue['suggested']) > 100 ? '...' : ''); ?>
                                            <span style="color: #999; font-size: 12px;">
                                                (长度：<?php echo mb_strlen($issue['suggested']); ?> 字符)
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="seo-issue success">
                    <div class="issue-title">
                        <i class="fas fa-check-circle"></i>
                        太好了！所有文章的 SEO 数据都很完美！
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>
                    <strong><?php echo SITE_NAME; ?></strong> &copy; <?php echo date('Y'); ?>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
