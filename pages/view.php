<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/SeoHelper.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();

$article = null;
$categories = $categoryModel->getAll();
$categoriesWithArticles = $categoryModel->getAllWithArticles();
$popularArticles = $articleModel->getPopular(10);
$recentChanges = $articleModel->getAll(10);

if (isset($_GET['slug'])) {
    $article = $articleModel->getBySlug($_GET['slug'], true);
    if ($article) {
        $articleModel->incrementViews($article['id']);
        $relatedArticles = $articleModel->getRelated($article['id'], 5);        
        $articleCategories = $categoryModel->getArticleCategories($article['id']);
    }
}

function generateTableOfContents($content) {
    if (empty($content)) {
        return '';
    }

    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $content);

    $xpath = new DOMXPath($dom);
    $headings = $xpath->query('//h1|//h2|//h3|//h4|//h5|//h6');

    if ($headings->length === 0) {
        return '<div class="notification is-light">本文无目录</div>';
    }

    $tocHTML = '<ul class="toc-list">';
    $currentLevel = 1;
    $index = 0;

    foreach ($headings as $heading) {
        // 将文章内容中的H1标签转换为H2标签，避免多个H1标签
        if ($heading->tagName === 'h1') {
            $newHeading = $dom->createElement('h2');
            while ($heading->firstChild) {
                $newHeading->appendChild($heading->firstChild);
            }
            foreach ($heading->attributes as $attr) {
                $newHeading->setAttribute($attr->name, $attr->value);
            }
            $heading->parentNode->replaceChild($newHeading, $heading);
            $heading = $newHeading;
        }
        
        $level = intval(substr($heading->tagName, 1));
        $id = 'heading-' . $index;
        $heading->setAttribute('id', $id);
        $text = $heading->textContent;

        if ($level > $currentLevel) {
            for ($i = $currentLevel; $i < $level; $i++) {
                $tocHTML .= '<ul>';
            }
        } elseif ($level < $currentLevel) {
            for ($i = $currentLevel; $i > $level; $i--) {
                $tocHTML .= '</ul></li>';
            }
        } elseif ($index > 0) {
            $tocHTML .= '</li>';
        }

        $tocHTML .= '<li><a href="#' . $id . '">' . htmlspecialchars($text) . '</a>';
        $currentLevel = $level;
        $index++;
    }

    // 更新内容中的标题级别
    $content = $dom->saveHTML();
    
    for ($i = $currentLevel; $i >= 1; $i--) {
        $tocHTML .= '</li></ul>';
    }

    return $tocHTML;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">      
    <meta name="description" content="<?php echo $article ? (htmlspecialchars($article['summary'] ?? '') ?: htmlspecialchars($article['title']) . ' - 邦国崛起百科专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC国战服等内容的自由百科全书，提供详细的知识和信息') : '邦国崛起百科 - 专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC国战服等内容的自由开放百科全书平台，收录各领域知识，欢迎用户贡献内容'; ?>">
    <meta name="keywords" content="<?php echo $article ? '邦国崛起, ' . htmlspecialchars($article['title']) : '邦国崛起, 百科, 邦国, 国战服, 国产服, 国内java服 务器, MC国战服, 我的世界, MC, 我的世界java版, 我的世界服务器, 我的世界java版服务器, mc国战服, mc国战服务器, mc战争服, 我的世界邦国崛起, mc邦国崛起, 我的世界帝国崛起, 我的世界王国崛起, 我的世界服务器ip地址, 我的世界服务器地址, 我的世界服务器搭建, 我的世界服务器租赁, 我的世界服务器推荐, 我的世界国战, 我的世界国战服务器, 我的世界战国mod, 我的世界国际服, 知识'; ?>">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?php echo $article ? htmlspecialchars($article['title']) : SITE_NAME; ?>">
    <meta property="og:description" content="<?php echo $article ? (htmlspecialchars($article['summary'] ?? '') ?: htmlspecialchars($article['title']) . ' - 邦国崛起百科专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC国战服等内容的自由百科全书，提供详细的知识和信息') : '邦国崛起百科 - 专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC国战服等内容的自由开放百科全书平台，收录各领域知识，欢迎用户贡献内容'; ?>">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/pages/view/<?php echo isset($_GET['slug']) ? urlencode($_GET['slug']) : ''; ?>">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/pages/view/<?php echo isset($_GET['slug']) ? urlencode($_GET['slug']) : ''; ?>">     
    <title><?php echo $article ? htmlspecialchars($article['title']) . ' - ' . SITE_NAME : SITE_NAME . ' - 自由的百科全书'; ?></title>
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">   
    <link rel="stylesheet" href="/css/wiki.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Clarity tracking code for https://wiki.bgjq.top/ -->
    <script>
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i+"?ref=bwt";
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);      
        })(window, document, "clarity", "script", "vnqqxpqs20");
    </script>
    <!-- Schema.org 结构化数据 -->
    <?php if ($article): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "<?php echo htmlspecialchars($article['title']); ?>",       
        "description": "<?php echo htmlspecialchars($article['summary'] ?? $article['title']); ?>",
        "url": "<?php echo CANONICAL_URL; ?>/pages/view/<?php echo urlencode($article['slug']); ?>/",
        "dateCreated": "<?php echo $article['created_at']; ?>",
        "dateModified": "<?php echo $article['updated_at']; ?>",
        "datePublished": "<?php echo $article['created_at']; ?>",
        "author": {
            "@type": "Person",
            "name": "<?php echo htmlspecialchars($article['author_name']); ?>"  
        },
        "publisher": {
            "@type": "Organization",
            "name": "<?php echo SITE_NAME; ?>",
            "logo": {
                "@type": "ImageObject",
                "url": "<?php echo SITE_URL; ?>/images/favicon.ico"
            }
        },
        "mainEntityOfPage": {
            "@type": "WebPage",
            "@id": "<?php echo CANONICAL_URL; ?>/pages/view/<?php echo urlencode($article['slug']); ?>/"
        }
    }
    </script>
    <?php endif; ?>
    <!-- 自动收录 -->
    <script>
    (function(){
    var el = document.createElement("script");
    el.src = "https://lf1-cdn-tos.bytegoofy.com/goofy/ttzz/push.js?bebafc0267eb8ed249e06670169ded5a43b9c191ea6648f9a76288961b8e76a33d72cd14f8a76432df3935ab77ec54f830517b3cb210f7fd334f50ccb772134a";
    el.id = "ttzz";
    var s = document.getElementsByTagName("script")[0];
    s.parentNode.insertBefore(el, s);
    })(window)
    </script>
    <!-- 时间因子提交 -->
    <?php if ($article): ?>
    <meta property="bytedance:published_time" content="<?php echo date('Y-m-d\TH:i:s+08:00', strtotime($article['created_at'])); ?>" />
    <meta property="bytedance:lrDate_time" content="<?php echo date('Y-m-d\TH:i:s+08:00', strtotime($article['updated_at'])); ?>" />
    <meta property="bytedance:updated_time" content="<?php echo date('Y-m-d\TH:i:s+08:00', strtotime($article['updated_at'])); ?>" />
    <?php else: ?>
    <meta property="bytedance:published_time" content="2023-01-01T00:00:00+08:00" />
    <meta property="bytedance:lrDate_time" content="<?php echo date('Y-m-d\TH:i:s+08:00'); ?>" />
    <meta property="bytedance:updated_time" content="<?php echo date('Y-m-d\TH:i:s+08:00'); ?>" />
    <?php endif; ?>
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
                        <a href="/pages/all.php">所有条目</a>
                    </div>
                    <?php if (!empty($categories)): ?>
                    <div class="menu-group">
                        <div class="menu-group-title">分类</div>
                        <div class="menu-group-content">
                            <?php foreach ($categories as $category): ?>        
                            <div class="navbar-item">
                                <a href="/pages/all.php?category=<?php echo urlencode($category['slug']); ?>"><?php echo htmlspecialchars($category['name']); ?></a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($popularArticles)): ?>
                    <div class="menu-group">
                        <div class="menu-group-title">条目目录</div>
                        <div class="menu-group-content">
                            <?php foreach ($popularArticles as $art): ?>        
                            <div class="navbar-item">
                                <a href="/pages/view/<?php echo urlencode($art['slug']); ?>"><?php echo htmlspecialchars($art['title']); ?></a>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($userModel->isAdmin()): ?>
                    <div class="navbar-item">
                        <a href="/pages/create.php">创建条目</a>
                    </div>
                    <?php endif; ?>
                    <?php if ($userModel->isAdmin()): ?>
                        <div class="navbar-item">
                            <a href="/pages/admin.php">管理员面板</a>
                        </div>
                    <?php endif; ?>
                    
                    <!-- 关于页面下拉菜单 -->
                    <div class="menu-group">
                        <div class="menu-group-title">关于</div>
                        <div class="menu-group-content">
                            <div class="navbar-item">
                                <a href="/license/">知识共享协议</a>
                            </div>
                            <div class="navbar-item">
                                <a href="/guidelines/">用户编辑准则</a>
                            </div>
                            <div class="navbar-item">
                                <a href="/standards/">词条收录标准</a>
                            </div>
                            <div class="navbar-item">
                                <a href="/disclaimer/">免责声明</a>
                            </div>
                            <div class="navbar-item">
                                <a href="/faq/">常见问题</a>
                            </div>
                            <div class="navbar-item">
                                <a href="/feedback/">反馈渠道</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="navbar-end">
                    <div class="navbar-item">
                        <form id="searchForm" class="search-form">
                            <input class="form-control" type="text" id="searchInput" placeholder="搜索条目...">
                            <button class="button is-info" type="submit">搜索</button>
                        </form>
                    </div>
                    <div class="navbar-item">
                        <?php if ($userModel->isLoggedIn()): ?>
                            <div>
                                <span class="button is-static">
                                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </span>
                                <button id="logoutBtn" class="button is-light"> 退出</button>
                            </div>
                        <?php else: ?>
                            <div>
                                <a href="/pages/login.php" class="button is-light">登录</a>
                                <a href="/pages/register.php" class="button is-primary">注册</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <section class="content-wrapper">
        <div class="container">
            <!-- 面包屑导航 -->
            <div class="breadcrumb">
                <a href="/">首页</a>
                <span>/</span>
                <span><?php echo $article ? htmlspecialchars($article['title']) : '加载中...'; ?></span>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div id="articleContainer">
                        <?php if (!$article): ?>
                            <div class="notification is-danger">缺少文章参数或文章不存在</div>
                        <?php else: ?>
                            <div class="card">
                                <div class="card-content">
                                    <div class="buttons are-small mb-4">        
                                        <a href="/" class="button is-light">    
                                            <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
                                            <span>返回首页</span>
                                        </a>
                                        <?php if ($userModel->isLoggedIn() && ($userModel->isAdmin() || $userModel->canEditArticle($article['id']))): ?> 
                                        <a href="/pages/edit.php?id=<?php echo $article['id']; ?>" class="button is-warning">
                                            <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                            <span>编辑</span>
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                    <h1 class="title"><?php echo htmlspecialchars($article['title']); ?></h1>
                                    <div class="tags mb-4">
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-user"></i></span>
                                            <span><?php echo htmlspecialchars($article['author_name'] ?? '匿名'); ?></span>
                                        </span>
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                            <span><?php echo htmlspecialchars($article['views']); ?> 浏览</span>
                                        </span>
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-calendar-alt"></i></span>
                                            <span><?php echo date('Y-m-d', strtotime($article['created_at'])); ?></span>
                                        </span>
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-sync-alt"></i></span>
                                            <span><?php echo date('Y-m-d', strtotime($article['updated_at'])); ?></span>
                                        </span>
                                    </div>
                                    <?php if (!empty($articleCategories)): ?>   
                                    <div class="tags mb-4">
                                        <?php foreach ($articleCategories as $cat): ?>
                                        <span class="tag is-primary">
                                            <a href="/pages/all.php?category=<?php echo urlencode($cat['slug']); ?>" style="color: white; text-decoration: none;">
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </a>
                                        </span>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                    <div class="article-content">
                                        <?php 
                                            // 确保文章内容中没有H1标签，避免与页面标题冲突
                                            $content = $article['content_html'] ?? $article['content'];
                                            if (!empty($content)) {
                                                $dom = new DOMDocument();
                                                @$dom->loadHTML('<?xml encoding="UTF-8">' . $content);
                                                $xpath = new DOMXPath($dom);
                                                $h1Tags = $xpath->query('//h1');
                                                foreach ($h1Tags as $h1) {
                                                    $h2 = $dom->createElement('h2');
                                                    while ($h1->firstChild) {
                                                        $h2->appendChild($h1->firstChild);
                                                    }
                                                    foreach ($h1->attributes as $attr) {
                                                        $h2->setAttribute($attr->name, $attr->value);
                                                    }
                                                    $h1->parentNode->replaceChild($h2, $h1);
                                                }
                                                $content = $dom->saveHTML();
                                            }
                                            echo $content;
                                        ?>
                                        <div class="bgjq-wiki-footer">
                                            <div class="footer-info">
                                                <div class="info-section">
                                                    <h4>编辑历史</h4>
                                                    <?php 
                                                        $revisions = $articleModel->getRevisions($article['id']);
                                                        if (!empty($revisions)) {
                                                            $latestRevision = $revisions[0];
                                                    ?>
                                                    <p>最后编辑: <?php echo date('Y-m-d H:i:s', strtotime($latestRevision['created_at'])); ?></p>
                                                    <p>编辑者: <?php echo htmlspecialchars($latestRevision['editor_name'] ?? '匿名'); ?></p>
                                                    <p>编辑次数: <?php echo count($revisions); ?></p>
                                                    <?php } else { ?>
                                                    <p>暂无编辑历史</p>
                                                    <?php } ?>
                                                </div>
                                                <div class="info-section">
                                                    <h4>相关统计</h4>
                                                    <p>浏览次数: <?php echo htmlspecialchars($article['views']); ?></p>
                                                    <p>创建时间: <?php echo date('Y-m-d', strtotime($article['created_at'])); ?></p>
                                                    <p>更新时间: <?php echo date('Y-m-d', strtotime($article['updated_at'])); ?></p>
                                                </div>
                                                <div class="info-section">
                                                    <h4>版权声明</h4>
                                                    <p>© <?php echo date('Y'); ?> 邦国崛起百科</p>
                                                    <p>知识共享协议</p>
                                                </div>
                                                <div class="info-section">
                                                    <h4>快速操作</h4>
                                                    <div class="quick-actions">
                                                        <?php if ($userModel->isLoggedIn() && ($userModel->isAdmin() || $userModel->canEditArticle($article['id']))): ?>
                                                        <a href="/pages/edit.php?id=<?php echo $article['id']; ?>" class="button is-small is-warning">
                                                            <i class="fas fa-edit"></i> 编辑
                                                        </a>
                                                        <?php endif; ?>
                                                        <button class="button is-small is-light" onclick="window.print()">
                                                            <i class="fas fa-print"></i> 打印
                                                        </button>
                                                        <button class="button is-small is-light" onclick="window.share()">
                                                            <i class="fas fa-share-alt"></i> 分享
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <img src="/images/BGJQ_WIKI.webp" alt="邦国崛起WIKI编写组" class="bgjq-wiki-image">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <?php if (!empty($relatedArticles)): ?>
                            <div class="mt-6">
                                <h3 class="title is-4">相关条目</h3>
                                <div class="columns is-multiline">
                                    <?php foreach ($relatedArticles as $relArt): ?>
                                    <div class="column is-half">
                                        <a href="/pages/view/<?php echo urlencode($relArt['slug']); ?>" class="card article-card-link">
                                            <div class="card-content">
                                                <div class="content">
                                                    <h4 class="title is-5"><?php echo htmlspecialchars($relArt['title']); ?></h4>
                                                    <p class="is-size-7 has-text-grey">
                                                        浏览: <?php echo htmlspecialchars($relArt['views']); ?> | 更新: <?php echo date('Y-m-d', strtotime($relArt['updated_at'])); ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <div class="mt-6">
                                <h3 class="title is-4">分享条目</h3>
                                <div class="buttons">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(CANONICAL_URL . '/pages/view/' . $article['slug'] . '/'); ?>" target="_blank" class="button is-primary is-light">
                                        <span class="icon"><i class="fab fa-facebook-f"></i></span>
                                        <span>Facebook</span>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?text=<?php echo urlencode($article['title']); ?>&url=<?php echo urlencode(CANONICAL_URL . '/pages/view/' . $article['slug'] . '/'); ?>" target="_blank" class="button is-info is-light">
                                        <span class="icon"><i class="fab fa-twitter"></i></span>
                                        <span>Twitter</span>
                                    </a>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(CANONICAL_URL . '/pages/view/' . $article['slug'] . '/'); ?>&title=<?php echo urlencode($article['title']); ?>" target="_blank" class="button is-link is-light">
                                        <span class="icon"><i class="fab fa-linkedin-in"></i></span>
                                        <span>LinkedIn</span>
                                    </a>
                                    <a href="https://wa.me/?text=<?php echo urlencode($article['title'] . ' - ' . CANONICAL_URL . '/pages/view/' . $article['slug'] . '/'); ?>" target="_blank" class="button is-success is-light">
                                        <span class="icon"><i class="fab fa-whatsapp"></i></span>
                                        <span>WhatsApp</span>
                                    </a>
                                </div>
                            </div>

                            <div class="mt-6">
                                <a href="#" id="backToTop" class="button is-primary is-outlined is-fullwidth">
                                    <span class="icon"><i class="fas fa-arrow-up"></i></span>
                                    <span>返回顶部</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="sidebar">
                        <!-- 侧边栏树形目录 -->
                        <div class="sidebar-box sidebar-tree-directory">
                            <h3 onclick="toggleSidebarTree()" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between;">
                                <span><svg viewBox="0 0 24 24" style="width: 22px; height: 22px;"><path d="M3 3a2 2 0 0 1 2-2h4.586a2 2 0 0 1 1.414.586l2.414 2.414A2 2 0 0 0 15.414 5H19a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3zm12 6H5v9h14V9h-4zM5 7h6V4H5v3z"/></svg> 条目目录</span>
                                <svg id="sidebarTreeToggleIcon" viewBox="0 0 24 24" style="width: 20px; height: 20px;"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
                            </h3>
                            <div id="sidebarTreeContent">
                                <?php if (empty($categoriesWithArticles)): ?>
                                    <div class="notification is-light">暂无分类</div>
                                <?php else: ?>
                                    <ul class="sidebar-tree-list">
                                        <?php foreach ($categoriesWithArticles as $category): ?>
                                        <li class="sidebar-tree-category">
                                            <div class="sidebar-tree-category-header" onclick="toggleSidebarCategory(this, event)">
                                                <span class="sidebar-tree-toggle"><svg viewBox="0 0 24 24"><path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/></svg></span>
                                                <span class="sidebar-tree-folder"><svg viewBox="0 0 24 24" style="fill: #ffc107;"><path d="M10 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/></svg></span>
                                                <span><?php echo htmlspecialchars($category['name']); ?> (<?php echo count($category['articles']); ?>)</span>
                                            </div>
                                            <ul class="sidebar-tree-articles collapsed">
                                                <?php foreach ($category['articles'] as $art): ?>
                                                <li>
                                                    <a href="/pages/view/<?php echo urlencode($art['slug']); ?>">
                                                        <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg> <?php echo htmlspecialchars($art['title']); ?>
                                                    </a>
                                                </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="sidebar-box">
                            <h3>目录</h3>
                            <?php
                            $tocHTML = '';
                            if ($article && isset($article['content_html'])) {  
                                $tocHTML = generateTableOfContents($article['content_html']);
                            }
                            echo $tocHTML ?: '<div class="notification is-light">本文无目录</div>';
                            ?>
                        </div>
                        <div class="sidebar-box">
                            <h3>最近修改</h3>
                            <?php if (empty($recentChanges)): ?>
                                <div class="notification is-light">暂无修改</div>
                            <?php else: ?>
                                <?php foreach ($recentChanges as $rcArt): ?>    
                                <a href="/pages/view/<?php echo urlencode($rcArt['slug']); ?>" class="panel-block">
                                    <?php echo htmlspecialchars($rcArt['title']); ?>
                                </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 公众号模块 -->
    <section class="wechat-subscription">
        <div class="container">
            <div class="wechat-subscription-title">
                关注我们
            </div>
            
            <div class="wechat-subscription-content">
                <div class="wechat-qr-code">
                    <img src="/images/公众号.jpg" alt="公众号二维码" loading="lazy">
                    <div class="wechat-qr-label">公众号</div>
                </div>
                
                <div class="wechat-qr-code">
                    <img src="/images/抖音号.png" alt="抖音号二维码" loading="lazy">
                    <div class="wechat-qr-label">抖音号</div>
                </div>
                
                <div class="wechat-qr-code">
                    <img src="/images/视频号.jpg" alt="视频号二维码" loading="lazy">
                    <div class="wechat-qr-label">视频号</div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>
                    <strong><?php echo SITE_NAME; ?></strong> &copy; <?php echo date('Y'); ?> | <a href="https://wiki.bgjq.top/pages/view/n-a-1">赞赏和支持</a> 
                </p>
            </div>
        </div>
    </footer>

    <script src="/js/main.js"></script>
    <script>
        // 分享功能
        window.share = function() {
            const url = window.location.href;
            const title = document.title;
            
            if (navigator.share) {
                // 使用Web Share API
                navigator.share({
                    title: title,
                    url: url
                }).catch(err => {
                    console.error('分享失败:', err);
                    fallbackShare(url, title);
                });
            } else {
                // 降级方案
                fallbackShare(url, title);
            }
        };
        
        function fallbackShare(url, title) {
            // 创建一个临时链接并复制到剪贴板
            const textArea = document.createElement('textarea');
            textArea.value = url;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            alert('链接已复制到剪贴板');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // 返回顶部
            const backToTopBtn = document.getElementById('backToTop');
            if (backToTopBtn) {
                backToTopBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // 目录点击滚动
            const tocLinks = document.querySelectorAll('.toc-list a[href^="#"]');
            tocLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });

        // 侧边栏树形目录展开/收起
        function toggleSidebarTree() {
            const content = document.getElementById('sidebarTreeContent');
            const iconSvg = document.getElementById('sidebarTreeToggleIcon');
            content.classList.toggle('collapsed');
            if (content.classList.contains('collapsed')) {
                iconSvg.style.transform = 'rotate(-180deg)';
            } else {
                iconSvg.style.transform = 'rotate(0deg)';
            }
        }

        function toggleSidebarCategory(header, event) {
            event.stopPropagation();
            const articlesList = header.nextElementSibling;
            const toggleSvg = header.querySelector('.sidebar-tree-toggle svg');
            const folderSvg = header.querySelector('.sidebar-tree-folder svg');

            articlesList.classList.toggle('collapsed');

            if (articlesList.classList.contains('collapsed')) {
                toggleSvg.innerHTML = '<path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z"/>';
                folderSvg.innerHTML = '<path d="M10 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/>';
            } else {
                toggleSvg.innerHTML = '<path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>';
                folderSvg.innerHTML = '<path d="M20 6h-8l-2-2H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H4V8h16v10z"/>';
            }
        }
    </script>
</body>
</html>