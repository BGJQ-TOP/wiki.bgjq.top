<?php require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/Category.php';
require_once __DIR__ . '/../includes/User.php';
$userModel = new User();
$articleModel = new Article();
$categoryModel = new Category();

$categories = $categoryModel->getAll();
$popularArticles = $articleModel->getPopular(10);
$recentChanges = $articleModel->getAll(10);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="邦国崛起百科知识共享协议 - 了解本百科内容的知识共享许可方式，包括署名-相同方式共享4.0国际许可协议的具体条款和使用规范">
    <meta name="keywords" content="知识共享协议, CC BY-SA 4.0, 版权协议, 内容许可, 邦国崛起百科, 知识共享, 开放内容">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="知识共享协议 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科采用知识共享署名-相同方式共享4.0国际许可协议，了解本百科内容的使用规范和版权条款">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/license/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/license/">
    <title>知识共享协议 - 邦国崛起百科</title>
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/css/bulma.min.css">
    <link rel="stylesheet" href="/css/wiki.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Schema.org 结构化数据 -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "知识共享协议 - 邦国崛起百科",
        "description": "邦国崛起百科采用知识共享署名-相同方式共享4.0国际许可协议，了解本百科内容的使用规范和版权条款",
        "author": {
            "@type": "Organization",
            "name": "邦国崛起百科"
        },
        "publisher": {
            "@type": "Organization",
            "name": "邦国崛起百科",
            "logo": {
                "@type": "ImageObject",
                "url": "<?php echo SITE_URL; ?>/images/BGJQ_WIKI.webp"
            }
        },
        "datePublished": "2026-04-02",
        "dateModified": "2026-04-02"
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
                                    <a href="/pages/edit.php?id=license" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">知识共享协议</h1>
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
                                        <p><strong>重要声明：</strong>邦国崛起百科采用<strong>知识共享署名-相同方式共享4.0国际许可协议</strong>（CC BY-SA 4.0）。本页面详细说明了您在使用本百科内容时的权利和义务。</p>
                                    </div>

                                    <h2>协议概述</h2>
                                    <p>邦国崛起百科致力于构建一个开放、共享的知识平台。为了确保知识的自由流通和合理使用，我们采用知识共享署名-相同方式共享4.0国际许可协议（CC BY-SA 4.0）。该协议允许您自由地共享、使用、修改和分发本百科的内容，但需要遵守特定的条款。</p>

                                    <h2>许可条款</h2>
                                    <h3>1. 署名要求</h3>
                                    <p>当您使用、分享或修改本百科的内容时，必须提供适当的署名。署名应包括：</p>
                                    <ul>
                                        <li>内容来源："邦国崛起百科"</li>
                                        <li>链接指向：https://wiki.bgjq.top</li>
                                        <li>许可协议：CC BY-SA 4.0</li>
                                        <li>如果适用，注明是否进行了修改</li>
                                    </ul>

                                    <h3>2. 相同方式共享</h3>
                                    <p>如果您基于本百科的内容进行修改、转换或创作衍生作品，必须以相同或兼容的许可协议分发您的贡献。这意味着您必须使用CC BY-SA 4.0或兼容的协议来许可您的衍生作品。</p>

                                    <h3>3. 商业使用</h3>
                                    <p>本协议允许商业使用，包括但不限于：</p>
                                    <ul>
                                        <li>在商业网站或应用程序中使用本百科内容</li>
                                        <li>将内容用于商业出版物</li>
                                        <li>基于内容开发商业产品</li>
                                    </ul>
                                    <p>但必须遵守署名和相同方式共享的要求。</p>

                                    <h3>4. 禁止行为</h3>
                                    <p>在使用本百科内容时，您不得：</p>
                                    <ul>
                                        <li>暗示本百科认可您或您的使用方式</li>
                                        <li>以可能误导他人的方式使用内容</li>
                                        <li>违反适用的法律法规</li>
                                        <li>侵犯他人的合法权益</li>
                                    </ul>

                                    <h2>适用范围</h2>
                                    <p>本许可协议适用于邦国崛起百科的所有文本内容，包括但不限于：</p>
                                    <ul>
                                        <li>词条正文内容</li>
                                        <li>分类和标签信息</li>
                                        <li>用户贡献的文本内容</li>
                                    </ul>
                                    <p><strong>注意：</strong>本协议不适用于用户上传的图片、视频等多媒体文件，这些文件可能具有不同的许可条款。</p>

                                    <h2>例外情况</h2>
                                    <p>以下情况可能不受本许可协议约束：</p>
                                    <ul>
                                        <li>明确标注为其他许可协议的内容</li>
                                        <li>受版权保护且未获授权使用的内容</li>
                                        <li>法律法规禁止传播的内容</li>
                                    </ul>

                                    <h2>法律效力</h2>
                                    <p>本许可协议具有法律约束力。如果您违反协议条款，本百科有权要求您停止使用相关内容，并可能采取法律行动。协议的具体法律条款以知识共享组织发布的正式文本为准。</p>

                                    <h2>协议变更</h2>
                                    <p>邦国崛起百科保留修改本许可协议的权利。重大变更将在网站显著位置公告。继续使用本百科内容即表示您接受修改后的协议。</p>

                                    <h2>联系我们</h2>
                                    <p>如果您对本许可协议有任何疑问，或需要获得特殊使用许可，请通过<a href="/feedback/">反馈渠道</a>与我们联系。</p>

                                    <div class="notification is-warning">
                                        <p><strong>免责声明：</strong>本页面仅提供协议概述，不构成法律建议。如需详细的法律解释，请参阅<a href="https://creativecommons.org/licenses/by-sa/4.0/deed.zh" target="_blank">知识共享署名-相同方式共享4.0国际许可协议的完整文本</a>。</p>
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
</body>
</html>