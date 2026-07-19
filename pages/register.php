<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();
$categories = $categoryModel->getAll();
$popularArticles = $articleModel->getPopular(10);
if ($userModel->isLoggedIn()) {
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="注册邦国崛起百科账号，创建您的个人资料，开始创建和编辑百科条目，为知识库贡献有价值的知识内容">
    <meta name="keywords" content="邦国崛起, 注册, 百科, 用户注册, 新账号, 创建账号, 我的世界服务器, 我的世界国战服, MC国战服, 我的世界java版服务器, 知识库, 内容贡献">
    <meta name="author" content="邦国崛起百科">
    <meta name="robots" content="noindex, follow">
    <meta property="og:title" content="注册 - <?php echo SITE_NAME; ?>">
    <meta property="og:description" content="注册邦国崛起百科账号，创建个人资料，开始创建和编辑条目，贡献知识">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/pages/register.php">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/pages/register.php">
    <title>注册 - <?php echo SITE_NAME; ?>，创建新账号</title>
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
                    <?php if ($userModel->isLoggedIn()): ?>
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
            <div class="auth-form">
                <h2>注册</h2>
                <form id="registerForm">
                    <div class="form-group">
                        <label for="username">用户名</label>
                        <input class="form-control" type="text" id="username" placeholder="请输入用户名" required>
                        <p class="help">用户名只能包含字母、数字和下划线</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">邮箱（可选）</label>
                        <input class="form-control" type="email" id="email" placeholder="请输入邮箱">
                        <p class="help">用于密码找回和重要通知</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">密码</label>
                        <input class="form-control" type="password" id="password" placeholder="请输入密码" required>
                        <p class="help">密码长度至少为6位</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">确认密码</label>
                        <input class="form-control" type="password" id="confirmPassword" placeholder="请再次输入密码" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="inviteCode">邀请码</label>
                        <input class="form-control" type="text" id="inviteCode" placeholder="请输入邀请码" required>
                        <p class="help">请联系管理员获取邀请码</p>
                    </div>
                    
                    <div class="form-group">
                        <button class="button is-primary" type="submit">
                            <i class="fas fa-user-plus"></i> 注册
                        </button>
                    </div>
                </form>
                
                <div class="text-center mt-4">
                    <p>已有账号？<a href="/pages/login.php">立即登录</a></p>
                </div>
                
                <div id="message" class="mt-4"></div>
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
    <script src="/js/register.js"></script>
</body>
</html>
