<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();

$categories = $categoryModel->getAll();
$popularArticles = $articleModel->getPopular(10);
$recentChanges = $articleModel->getAll(10);

// 处理反馈提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $url = trim($_POST['url'] ?? '');
    
    $errors = [];
    
    // 验证必填字段
    if (empty($name)) {
        $errors[] = '请输入您的姓名';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = '请输入有效的邮箱地址';
    }
    if (empty($type)) {
        $errors[] = '请选择反馈类型';
    }
    if (empty($subject)) {
        $errors[] = '请输入反馈主题';
    }
    if (empty($message)) {
        $errors[] = '请输入反馈内容';
    }
    
    if (empty($errors)) {
        // 这里可以添加邮件发送或数据库存储逻辑
        $success = true;
        
        // 清空表单数据
        $name = $email = $type = $subject = $message = $url = '';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="邦国崛起百科反馈渠道 - 提供多种反馈方式，包括问题报告、建议提交、内容纠错等，欢迎用户参与平台建设">
    <meta name="keywords" content="反馈渠道, 问题报告, 建议提交, 内容纠错, 邦国崛起百科, 用户反馈, 社区参与">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="反馈渠道 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科反馈渠道，为用户提供问题报告、建议提交、内容纠错等多种反馈方式，共同参与平台建设">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/feedback/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/feedback/">
    <title>反馈渠道 - 邦国崛起百科</title>
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/css/bulma.min.css">
    <link rel="stylesheet" href="/css/wiki.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Schema.org 结构化数据 -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ContactPage",
        "name": "反馈渠道 - 邦国崛起百科",
        "description": "邦国崛起百科反馈渠道，为用户提供问题报告、建议提交、内容纠错等多种反馈方式",
        "mainEntity": {
            "@type": "Organization",
            "name": "邦国崛起百科",
            "url": "<?php echo SITE_URL; ?>"
        }
    }
    </script>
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

            
            <div class="row">
                <div class="col-md-8">
                    <div id="articleContainer">
                        <div class="card">
                            <div class="card-content">
                                <div class="buttons are-small mb-4">        
                                    <a href="/" class="button is-light">    
                                        <span class="icon is-small"><i class="fas fa-arrow-left"></i></span>
                                        <span>返回首页</span>
                                    </a>
                                    <?php if ($userModel->isAdmin()): ?> 
                                    <a href="/pages/edit.php?id=feedback" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">反馈渠道</h1>
                                <div class="tags mb-4">
                                    <span class="tag is-light">
                                        <span class="icon is-small"><i class="fas fa-user"></i></span>
                                        <span>系统</span>
                                    </span>
                                    <span class="tag is-light">
                                        <span class="icon is-small"><i class="fas fa-calendar-alt"></i></span>
                                        <span>2024-12-01</span>
                                    </span>
                                </div>
                                <div class="article-content">
                                    <div class="notification is-info">
                                        <p><strong>欢迎反馈：</strong>您的意见和建议对邦国崛起百科的发展至关重要。我们重视每一位用户的反馈，并将认真处理每一条建议。</p>
                                    </div>

                                    <?php if (isset($success) && $success): ?>
                                        <div class="notification is-success">
                                            <p><strong>感谢您的反馈！</strong>我们已经收到您的消息，将在3个工作日内回复。如有紧急问题，请通过其他渠道联系我们。</p>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($errors)): ?>
                                        <div class="notification is-danger">
                                            <ul>
                                                <?php foreach ($errors as $error): ?>
                                                    <li><?php echo htmlspecialchars($error); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <h2>在线反馈表单</h2>
                                    <p>请使用以下表单提交您的反馈。带<span class="has-text-danger">*</span>的字段为必填项。</p>

                                    <form method="post" action="/feedback/">
                                        <div class="field">
                                            <label class="label">姓名 <span class="has-text-danger">*</span></label>
                                            <div class="control">
                                                <input class="input" type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label class="label">邮箱 <span class="has-text-danger">*</span></label>
                                            <div class="control">
                                                <input class="input" type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label class="label">反馈类型 <span class="has-text-danger">*</span></label>
                                            <div class="control">
                                                <div class="select is-fullwidth">
                                                    <select name="type" required>
                                                        <option value="">请选择反馈类型</option>
                                                        <option value="content_error" <?php echo (($type ?? '') === 'content_error') ? 'selected' : ''; ?>>内容错误</option>
                                                        <option value="technical_issue" <?php echo (($type ?? '') === 'technical_issue') ? 'selected' : ''; ?>>技术问题</option>
                                                        <option value="suggestion" <?php echo (($type ?? '') === 'suggestion') ? 'selected' : ''; ?>>功能建议</option>
                                                        <option value="copyright" <?php echo (($type ?? '') === 'copyright') ? 'selected' : ''; ?>>版权问题</option>
                                                        <option value="other" <?php echo (($type ?? '') === 'other') ? 'selected' : ''; ?>>其他问题</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label class="label">反馈主题 <span class="has-text-danger">*</span></label>
                                            <div class="control">
                                                <input class="input" type="text" name="subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>" placeholder="请简要描述反馈内容" required>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label class="label">相关页面URL</label>
                                            <div class="control">
                                                <input class="input" type="url" name="url" value="<?php echo htmlspecialchars($url ?? ''); ?>" placeholder="https://wiki.bgjq.top/pages/view/...">
                                            </div>
                                        </div>

                                        <div class="field">
                                            <label class="label">详细内容 <span class="has-text-danger">*</span></label>
                                            <div class="control">
                                                <textarea class="textarea" name="message" rows="8" placeholder="请详细描述您的问题或建议，包括具体的错误信息、改进建议等" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                                            </div>
                                        </div>

                                        <div class="field">
                                            <div class="control">
                                                <button type="submit" class="button is-primary">提交反馈</button>
                                            </div>
                                        </div>
                                    </form>

                                    <h2>其他反馈方式</h2>
                                    
                                    <div class="columns">
                                        <div class="column">
                                            <div class="box">
                                                <h3 class="title is-5"><i class="fas fa-external-link-alt"></i> 外部反馈平台</h3>
                                                <p>我们推荐使用专门的反馈平台来提交问题和建议：</p>
                                                <div class="has-text-centered">
                                                    <a href="https://suggest.bgjq.top" class="button is-info is-medium" target="_blank">
                                                        <i class="fas fa-comments"></i> &nbsp;前往建议平台
                                                    </a>
                                                </div>
                                                <p class="help">该平台专门用于收集用户反馈，提供更好的跟踪和管理功能。</p>
                                            </div>
                                        </div>
                                        
                                        <div class="column">
                                            <div class="box">
                                                <h3 class="title is-5"><i class="fas fa-envelope"></i> 邮件反馈</h3>
                                                <p>对于复杂问题或需要附件支持的情况，请发送邮件至：</p>
                                                <div class="has-text-centered">
                                                    <a href="mailto:admin@bgjq.top" class="button is-link is-medium">
                                                        <i class="fas fa-envelope"></i> &nbsp;admin@bgjq.top
                                                    </a>
                                                </div>
                                                <p class="help">请在邮件主题中注明"邦国崛起百科反馈"。</p>
                                            </div>
                                        </div>
                                    </div>

                                    <h2>反馈处理流程</h2>
                                    
                                    <div class="steps">
                                        <div class="step-item">
                                            <div class="step-marker">1</div>
                                            <div class="step-content">
                                                <p class="step-title">提交反馈</p>
                                                <p>通过上述任一渠道提交您的反馈</p>
                                            </div>
                                        </div>
                                        
                                        <div class="step-item">
                                            <div class="step-marker">2</div>
                                            <div class="step-content">
                                                <p class="step-title">确认接收</p>
                                                <p>系统自动发送确认邮件（如提供邮箱）</p>
                                            </div>
                                        </div>
                                        
                                        <div class="step-item">
                                            <div class="step-marker">3</div>
                                            <div class="step-content">
                                                <p class="step-title">问题分类</p>
                                                <p>管理员根据反馈类型进行分类处理</p>
                                            </div>
                                        </div>
                                        
                                        <div class="step-item">
                                            <div class="step-marker">4</div>
                                            <div class="step-content">
                                                <p class="step-title">处理反馈</p>
                                                <p>相关负责人员处理反馈内容</p>
                                            </div>
                                        </div>
                                        
                                        <div class="step-item">
                                            <div class="step-marker">5</div>
                                            <div class="step-content">
                                                <p class="step-title">回复用户</p>
                                                <p>在3个工作日内通过邮件回复处理结果</p>
                                            </div>
                                        </div>
                                    </div>

                                    <h2>反馈类型说明</h2>
                                    
                                    <div class="columns">
                                        <div class="column">
                                            <article class="message is-info">
                                                <div class="message-header">
                                                    <p>内容错误</p>
                                                </div>
                                                <div class="message-body">
                                                    <p><strong>适用情况：</strong>词条内容存在事实错误、过时信息、语法错误等。</p>
                                                    <p><strong>处理时限：</strong>1-3个工作日</p>
                                                    <p><strong>建议提供：</strong>具体错误描述、正确信息、引用来源</p>
                                                </div>
                                            </article>
                                        </div>
                                        
                                        <div class="column">
                                            <article class="message is-warning">
                                                <div class="message-header">
                                                    <p>技术问题</p>
                                                </div>
                                                <div class="message-body">
                                                    <p><strong>适用情况：</strong>网站功能异常、页面错误、性能问题等。</p>
                                                    <p><strong>处理时限：</strong>1-5个工作日</p>
                                                    <p><strong>建议提供：</strong>浏览器信息、错误截图、操作步骤</p>
                                                </div>
                                            </article>
                                        </div>
                                    </div>

                                    <div class="columns">
                                        <div class="column">
                                            <article class="message is-success">
                                                <div class="message-header">
                                                    <p>功能建议</p>
                                                </div>
                                                <div class="message-body">
                                                    <p><strong>适用情况：</strong>新功能建议、界面改进、用户体验优化等。</p>
                                                    <p><strong>处理时限：</strong>7-14个工作日</p>
                                                    <p><strong>建议提供：</strong>详细需求描述、使用场景、预期效果</p>
                                                </div>
                                            </article>
                                        </div>
                                        
                                        <div class="column">
                                            <article class="message is-danger">
                                                <div class="message-header">
                                                    <p>版权问题</p>
                                                </div>
                                                <div class="message-body">
                                                    <p><strong>适用情况：</strong>侵权内容、版权声明错误、授权问题等。</p>
                                                    <p><strong>处理时限：</strong>1-3个工作日（紧急）</p>
                                                    <p><strong>建议提供：</strong>权利证明、侵权证据、联系方式</p>
                                                </div>
                                            </article>
                                        </div>
                                    </div>

                                    <h2>反馈注意事项</h2>
                                    
                                    <div class="notification is-light">
                                        <p><strong>为了提高反馈处理效率，请遵守以下注意事项：</strong></p>
                                        <ul>
                                            <li>请使用文明礼貌的语言，避免人身攻击</li>
                                            <li>提供尽可能详细的信息，便于问题定位</li>
                                            <li>对于技术问题，请描述重现步骤和错误现象</li>
                                            <li>一次反馈只针对一个问题，避免多个问题混杂</li>
                                            <li>请勿重复提交相同内容的反馈</li>
                                            <li>尊重他人隐私，不泄露他人个人信息</li>
                                        </ul>
                                    </div>

                                    <div class="notification is-warning">
                                        <p><strong>紧急问题处理：</strong>对于严重影响使用的紧急问题，请通过邮件联系并在主题中注明"紧急"，我们将优先处理。</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="sidebar">
                        <div class="sidebar-box">
                            <h3>相关链接</h3>
                            <ul>
                                <?php if ($userModel->isAdmin()): ?>
                                <li><a href="/pages/create.php">创建新条目</a></li>
                                <?php endif; ?>
                                <li><a href="/pages/all.php">浏览所有条目</a></li>
                            </ul>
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
    <style>
        .steps {
            margin: 2rem 0;
        }
        .step-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .step-marker {
            background: #3273dc;
            color: white;
            border-radius: 50%;
            width: 2rem;
            height: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-weight: bold;
        }
        .step-content {
            flex: 1;
        }
        .step-title {
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .faq-item {
            margin-bottom: 2rem;
            border-left: 4px solid #3273dc;
            padding-left: 1rem;
        }
        .faq-item h3 {
            cursor: pointer;
            color: #3273dc;
            margin-bottom: 0.5rem;
        }
        .faq-answer {
            display: block;
        }
    </style>
</body>
</html>