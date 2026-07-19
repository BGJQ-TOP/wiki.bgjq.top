<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();

$categories = $categoryModel->getAll();
$categoriesWithArticles = $categoryModel->getAllWithArticles();
$popularArticles = $articleModel->getPopular(10);
$recentChanges = $articleModel->getAll(10);

$pageTitle = '所有条目';
$articles = [];
$currentCategory = null;

$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
$categorySlug = isset($_GET['category']) ? trim($_GET['category']) : '';

if ($searchQuery) {
    $articles = $articleModel->search($searchQuery);
    $pageTitle = '搜索: ' . htmlspecialchars($searchQuery);
} elseif ($categorySlug) {
    $currentCategory = $categoryModel->getBySlug($categorySlug);
    if ($currentCategory) {
        $articles = $categoryModel->getArticlesByCategory($currentCategory['id'], 100);
        $pageTitle = htmlspecialchars($currentCategory['name']);
    } else {
        $articles = $articleModel->getAll(100);
    }
} else {
    $articles = $articleModel->getAll(100);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="邦国崛起百科 - 浏览所有百科条目，探索完整的知识宝库，专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC国战服等内容，按分类查找或搜索您感兴趣的内容">
    <meta name="keywords" content="邦国崛起, 百科, 邦国, 国战服, 国产服, 国内java服务器, MC国战服, 我的世界, MC, 我的世界java版, 我的世界服务器, 我的世界java版服务器, mc国战服, mc国战服务器, mc战争服, 我的世界邦国崛起, mc邦国崛起, 我的世界帝国崛起, 我的世界王国崛起, 我的世界服务器ip地址, 我的世界服务器地址, 我的世界服务器搭建, 我的世界服务器租赁, 我的世界服务器推荐, 我的世界国战, 我的世界国战服务器, 我的世界战国mod, 我的世界国际服, nodemc, node mc, mc服务器, mc主机, 所有条目, 知识库, 分类, 知识列表, 历史, 文化, 科技">
    <meta name="author" content="邦国崛起百科">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="所有条目 - <?php echo SITE_NAME; ?>">
    <meta property="og:description" content="浏览邦国崛起百科的所有条目，探索完整的知识宝库，涵盖邦国崛起、MC国战服、我的世界Java版服务器、我的世界服务器等各领域内容">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/pages/all.php">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/pages/all.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?>，百科全书知识搜索和分类浏览平台</title>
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
    <meta property="bytedance:published_time" content="2023-01-01T00:00:00+08:00" />
    <meta property="bytedance:lrDate_time" content="<?php echo date('Y-m-d\TH:i:s+08:00'); ?>" />
    <meta property="bytedance:updated_time" content="<?php echo date('Y-m-d\TH:i:s+08:00'); ?>" />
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
                        <form action="/pages/all.php" method="get" class="search-form">
                            <input class="form-control" type="text" name="search" id="searchInput" placeholder="搜索条目..." value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <button class="button is-info" type="submit">搜索</button>
                        </form>
                    </div>
                    <div class="navbar-item">
                        <?php if ($userModel->isLoggedIn()): ?>
                            <div>
                                <span class="button is-static">
                                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </span>
                                <button id="logoutBtn" class="button is-light">退出</button>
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
                <?php if ($searchQuery): ?>
                    <a href="/pages/all.php">所有条目</a>
                    <span>/</span>
                    <span>搜索: <?php echo htmlspecialchars($searchQuery); ?></span>
                <?php elseif ($currentCategory): ?>
                    <a href="/pages/all.php">所有条目</a>
                    <span>/</span>
                    <span><?php echo htmlspecialchars($currentCategory['name']); ?></span>
                <?php else: ?>
                    <span>所有条目</span>
                <?php endif; ?>
            </div>
            
            <h1><?php echo $pageTitle; ?></h1>
            <p>在这里您可以浏览所有百科条目，包括我的世界、我的世界服务器、我的世界国战服、MC国战服等相关内容，按分类查找或搜索您感兴趣的知识。</p>
            
            <div class="row">
                <div class="col-md-8">
                    <div id="articlesList">
                        <?php if (empty($articles)): ?>
                            <div class="notification is-info">暂无条目</div>
                        <?php else: ?>
                            <?php foreach ($articles as $article): ?>
                            <a href="/pages/view/<?php echo urlencode($article['slug']); ?>" class="card mb-4 article-card-link">
                                <div class="card-content">
                                    <h3 class="title is-4">
                                        <?php echo htmlspecialchars($article['title']); ?>
                                    </h3>
                                    <p class="mb-4"><?php echo htmlspecialchars($article['summary'] ?? '暂无摘要'); ?></p>
                                    <div class="tags">
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-eye"></i></span>
                                            <span><?php echo htmlspecialchars($article['views']); ?> 浏览</span>
                                        </span>
                                        <span class="tag is-light">
                                            <span class="icon is-small"><i class="fas fa-sync-alt"></i></span>
                                            <span><?php echo date('Y-m-d', strtotime($article['updated_at'])); ?></span>
                                        </span>
                                    </div>
                                </div>
                            </a>
                            <?php endforeach; ?>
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
                                                <?php foreach ($category['articles'] as $article): ?>
                                                <li>
                                                    <a href="/pages/view/<?php echo urlencode($article['slug']); ?>">
                                                        <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg> <?php echo htmlspecialchars($article['title']); ?>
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
                            <h3>分类</h3>
                            <?php if (empty($categories)): ?>
                                <div class="notification is-light">暂无分类</div>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                <a href="/pages/all.php?category=<?php echo urlencode($category['slug']); ?>" class="panel-block" style="display: flex; align-items: center; gap: 8px;">
                                    <svg viewBox="0 0 24 24" style="width: 18px; height: 18px; fill: #ffc107; flex-shrink: 0;"><path d="M10 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/></svg>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="sidebar-box">
                            <h3>最近修改</h3>
                            <?php if (empty($recentChanges)): ?>
                                <div class="notification is-light">暂无修改</div>
                            <?php else: ?>
                                <?php foreach ($recentChanges as $article): ?>
                                <a href="/pages/view/<?php echo urlencode($article['slug']); ?>" class="panel-block">
                                    <?php echo htmlspecialchars($article['title']); ?>
                                </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        <div class="sidebar-box">
                            <h3>快捷操作</h3>
                            <?php if ($userModel->isAdmin()): ?>
                            <a href="create.php" class="button is-primary">创建新条目</a>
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
        // 树形目录展开/收起功能
        function toggleTreeDirectory() {
            const content = document.getElementById('treeDirectoryContent');
            const title = document.querySelector('.tree-directory-title');
            content.classList.toggle('collapsed');
            title.classList.toggle('collapsed');
        }

        function toggleCategory(header, event) {
            event.stopPropagation();
            const articlesList = header.nextElementSibling;
            const toggleIcon = header.querySelector('.tree-toggle-icon i');
            const folderIcon = header.querySelector('.tree-folder-icon i');

            articlesList.classList.toggle('collapsed');

            if (articlesList.classList.contains('collapsed')) {
                toggleIcon.classList.remove('fa-chevron-down');
                toggleIcon.classList.add('fa-chevron-right');
                folderIcon.classList.remove('fa-folder-open');
                folderIcon.classList.add('fa-folder');
            } else {
                toggleIcon.classList.remove('fa-chevron-right');
                toggleIcon.classList.add('fa-chevron-down');
                folderIcon.classList.remove('fa-folder');
                folderIcon.classList.add('fa-folder-open');
            }
        }

        // 侧边栏树形目录展开/收起
        function toggleSidebarTree() {
            const content = document.getElementById('sidebarTreeContent');
            const iconSvg = document.getElementById('sidebarTreeToggleIcon');
            content.classList.toggle('collapsed');
            if (content.classList.contains('collapsed')) {
                iconSvg.innerHTML = '<path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>';
                iconSvg.style.transform = 'rotate(-180deg)';
            } else {
                iconSvg.innerHTML = '<path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>';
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
