<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();
$categories = $categoryModel->getAll();
$popularArticles = $articleModel->getPopular(10);
if (!$userModel->isLoggedIn() || !$userModel->isAdmin()) {
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="邦国崛起百科管理员面板，管理邀请码生成和使用、备份数据库、维护系统功能和设置">
    <meta name="keywords" content="邦国崛起, 管理员, 百科, 管理面板, 邀请码, 数据库备份, 我的世界服务器, 我的世界国战服, MC国战服, 我的世界java版服务器, 系统管理, 知识库管理">
    <meta name="author" content="邦国崛起百科">
    <meta name="robots" content="noindex, nofollow">
    <meta property="og:title" content="管理员面板 - <?php echo SITE_NAME; ?>">
    <meta property="og:description" content="邦国崛起百科管理员面板，管理邀请码、备份数据库、维护系统设置">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/pages/admin.php">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/pages/admin.php">
    <title>管理员面板 - <?php echo SITE_NAME; ?>，管理系统设置</title>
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
            <h1>管理员面板</h1>
            
            <div class="admin-panel">
                <h2>邀请码管理</h2>
                
                <div class="form-group">
                    <button id="generateCodeBtn" class="button is-primary">生成新邀请码</button>
                </div>
                
                <div id="newCodeDisplay" class="mt-3" style="display: none;">
                    <div class="notification is-success">
                        <p><strong>新邀请码已生成：</strong></p>
                        <p id="newCode"></p>
                    </div>
                </div>
                
                <hr>
                
                <h3>邀请码列表</h3>
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>邀请码</th>
                                <th>创建者</th>
                                <th>状态</th>
                                <th>使用者</th>
                                <th>创建时间</th>
                                <th>使用时间</th>
                            </tr>
                        </thead>
                        <tbody id="inviteCodesTable">
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <h2>数据库备份</h2>
                <div class="form-group">
                    <p>点击下方按钮备份数据库，备份文件将自动下载到您的设备。</p>
                    <a href="../backup_db.php" class="button is-primary">备份数据库</a>
                </div>
                
                <hr>
                
                <h2>版本管理</h2>
                <div class="form-group">
                    <label for="articleSelect">选择文章：</label>
                    <select id="articleSelect" class="form-control">
                        <option value="">请选择文章</option>
                        <?php 
                        $articles = $articleModel->getAll(100);
                        foreach ($articles as $article) {
                            echo '<option value="' . $article['id'] . '">' . htmlspecialchars($article['title']) . '</option>';
                        }
                        ?>
                    </select>
                </div>
                
                <div id="versionHistory" class="mt-4" style="display: none;">
                    <h3>版本历史</h3>
                    <div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>版本ID</th>
                                    <th>编辑者</th>
                                    <th>编辑摘要</th>
                                    <th>编辑时间</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody id="versionsTable"></tbody>
                        </table>
                    </div>
                </div>
                
                <div id="versionDetail" class="mt-4" style="display: none;">
                    <h3>版本详情</h3>
                    <div class="card">
                        <div class="card-content">
                            <div class="version-info mb-3">
                                <p><strong>版本ID：</strong><span id="versionId"></span></p>
                                <p><strong>编辑者：</strong><span id="versionEditor"></span></p>
                                <p><strong>编辑时间：</strong><span id="versionTime"></span></p>
                                <p><strong>编辑摘要：</strong><span id="versionSummary"></span></p>
                            </div>
                            <div class="version-content">
                                <h4>标题：</h4>
                                <div id="versionTitle" class="mb-3"></div>
                                <h4>内容：</h4>
                                <div id="versionContent" class="mb-3"></div>
                            </div>
                            <div class="mt-4">
                    <button id="rollbackBtn" class="button is-warning">回滚到此版本</button>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <h2>权限管理</h2>
    <div class="form-group">
        <label for="permissionArticleSelect">选择文章：</label>
        <select id="permissionArticleSelect" class="form-control">
            <option value="">请选择文章</option>
            <?php 
            $articles = $articleModel->getAll(100);
            foreach ($articles as $article) {
                echo '<option value="' . $article['id'] . '">' . htmlspecialchars($article['title']) . '</option>';
            }
            ?>
        </select>
    </div>

    <div id="permissionManagement" class="mt-4" style="display: none;">
        <h3>编辑权限管理</h3>
        
        <div class="form-group">
            <label for="userSelect">选择用户：</label>
            <select id="userSelect" class="form-control">
                <option value="">请选择用户</option>
                <?php 
                require_once __DIR__ . '/../includes/Database.php';
                $db = Database::getInstance();
                $users = $db->fetchAll("SELECT id, username FROM users WHERE is_admin = FALSE ORDER BY username");
                foreach ($users as $user) {
                    echo '<option value="' . $user['id'] . '">' . htmlspecialchars($user['username']) . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <button id="grantPermissionBtn" class="button is-success">授予编辑权限</button>
            <button id="revokePermissionBtn" class="button is-danger">撤销编辑权限</button>
        </div>

        <h4>当前有权限的用户</h4>
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>用户ID</th>
                        <th>用户名</th>
                        <th>授权时间</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody id="permissionsTable"></tbody>
            </table>
        </div>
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
    <script src="/js/admin.js"></script>
</body>
</html>
