<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();

$categories = $categoryModel->getAll();
$popularArticles = $articleModel->getPopular(10);
$recentChanges = $articleModel->getAll(10);

$pageTitle = '搜索';
$articles = [];
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : (isset($_GET['search']) ? trim($_GET['search']) : '');

if ($searchQuery) {
    $articles = $articleModel->search($searchQuery);
    $pageTitle = '搜索：' . htmlspecialchars($searchQuery);
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="邦国崛起百科 - 搜索百科条目，专注于邦国崛起、我的世界、我的世界服务器、我的世界国战服、MC 国战服等内容">
    <meta name="keywords" content="邦国崛起，百科，邦国，国战服，国产服，国内 java 服务器，MC 国战服，我的世界，MC, 我的世界 java 版，我的世界服务器，我的世界 java 版服务器，mc 国战服，mc 国战服务器，mc 战争服，我的世界邦国崛起，mc 邦国崛起，我的世界帝国崛起，我的世界王国崛起，搜索，知识搜索">
    <meta name="author" content="邦国崛起百科">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="<?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?>">
    <meta property="og:description" content="在邦国崛起百科中搜索您感兴趣的内容，涵盖邦国崛起、MC 国战服、我的世界 Java 版服务器、我的世界服务器等各领域知识">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/pages/search.php">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/pages/search.php<?php echo !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : ''; ?>">
    <title><?php echo $pageTitle; ?> - <?php echo SITE_NAME; ?>，百科全书知识搜索平台</title>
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
                <button class="navbar-toggle" id="navbarToggle">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
            </div>
            <div class="navbar-menu" id="navbarMenu">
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
                        <form action="/pages/search.php" method="get" class="search-form">
                            <input class="form-control" type="text" name="q" id="searchInput" placeholder="搜索条目..." value="<?php echo htmlspecialchars($searchQuery); ?>">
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
                <a href="/pages/search.php">搜索</a>
                <?php if ($searchQuery): ?>
                    <span>/</span>
                    <span><?php echo htmlspecialchars($searchQuery); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="row">
                <div class="col-md-8">
                    <h1><?php echo $pageTitle; ?></h1>
                    
                    <?php if ($searchQuery): ?>
                        <p class="mb-4">搜索结果：共找到 <?php echo count($articles); ?> 个结果</p>
                    <?php else: ?>
                        <p>请输入搜索关键词</p>
                    <?php endif; ?>
                    
                    <div id="articlesList">
                        <?php if (empty($articles)): ?>
                            <?php if ($searchQuery): ?>
                                <div class="notification is-info">未找到相关结果，请尝试其他关键词</div>
                            <?php else: ?>
                                <div class="notification is-info">暂无搜索结果</div>
                            <?php endif; ?>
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
                        <div class="sidebar-box">
                            <h3>分类</h3>
                            <?php if (empty($categories)): ?>
                                <div class="notification is-light">暂无分类</div>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                <a href="/pages/all.php?category=<?php echo urlencode($category['slug']); ?>" class="panel-block">
                                    <span class="panel-icon">
                                        <i class="fas fa-folder"></i>
                                    </span>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <div class="sidebar-box">
                            <h3>条目目录</h3>
                            <?php if (empty($popularArticles)): ?>
                                <div class="notification is-light">暂无条目</div>
                            <?php else: ?>
                                <?php foreach ($popularArticles as $article): ?>
                                <a href="/pages/view/<?php echo urlencode($article['slug']); ?>" class="panel-block">
                                    <?php echo htmlspecialchars($article['title']); ?>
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
</body>
</html>
