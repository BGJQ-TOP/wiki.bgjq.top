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
    <meta name="description" content="邦国崛起百科词条收录标准 - 明确词条收录范围、主题要求、内容质量标准，确保百科内容的专业性和权威性">
    <meta name="keywords" content="词条收录标准, 收录范围, 主题要求, 内容质量, 邦国崛起百科, 词条标准, 百科规范">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="词条收录标准 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科词条收录标准，明确收录范围和质量要求，确保百科内容的专业性和权威性，为用户提供高质量的知识服务">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/standards/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/standards/">
    <title>词条收录标准 - 邦国崛起百科</title>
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
        "headline": "词条收录标准 - 邦国崛起百科",
        "description": "邦国崛起百科词条收录标准，明确收录范围和质量要求，确保百科内容的专业性和权威性，为用户提供高质量的知识服务",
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
                                    <a href="/pages/edit.php?id=standards" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">词条收录标准</h1>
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
                                        <p><strong>收录原则：</strong>邦国崛起百科致力于收录具有知识价值、符合平台定位的内容。本页面详细说明了词条收录的具体标准和范围。</p>
                                    </div>

                                    <h2>收录范围</h2>
                                    <h3>1. 核心主题领域</h3>
                                    <p>邦国崛起百科主要收录以下领域的词条：</p>
                                    <ul>
                                        <li><strong>邦国崛起相关：</strong>游戏机制、历史背景、文化内涵、版本更新等</li>
                                        <li><strong>我的世界服务器：</strong>服务器介绍、技术配置、玩法特色、社区文化等</li>
                                        <li><strong>MC国战服：</strong>国战模式、服务器特色、游戏规则、历史事件等</li>
                                        <li><strong>游戏技术：</strong>服务器搭建、插件开发、性能优化等技术内容</li>
                                        <li><strong>游戏文化：</strong>玩家社区、赛事活动、创作作品等</li>
                                    </ul>

                                    <h3>2. 收录优先级</h3>
                                    <p>词条收录按以下优先级排序：</p>
                                    <ul>
                                        <li><strong>高优先级：</strong>核心主题的关键概念、重要人物、重大事件</li>
                                        <li><strong>中优先级：</strong>相关技术细节、次要概念、扩展内容</li>
                                        <li><strong>低优先级：</strong>边缘性内容、个人观点、非权威信息</li>
                                    </ul>

                                    <h2>基本收录要求</h2>
                                    <h3>1. 显著性</h3>
                                    <p>词条主题应具有一定的重要性：</p>
                                    <ul>
                                        <li>在相关领域具有公认的重要性</li>
                                        <li>有可靠的第三方来源证明其重要性</li>
                                        <li>对目标受众具有知识价值</li>
                                        <li>不是过于琐碎或边缘的内容</li>
                                    </ul>

                                    <h3>2. 可验证性</h3>
                                    <p>所有信息应有可靠来源支持：</p>
                                    <ul>
                                        <li>优先使用权威出版物和官方网站</li>
                                        <li>避免使用个人博客、论坛等非权威来源</li>
                                        <li>重要事实应有多个独立来源验证</li>
                                        <li>来源应易于访问和验证</li>
                                    </ul>

                                    <h3>3. 中立性</h3>
                                    <p>内容应保持客观中立：</p>
                                    <ul>
                                        <li>避免个人观点和主观评价</li>
                                        <li>平衡呈现不同观点（如存在争议）</li>
                                        <li>使用第三人称叙述</li>
                                        <li>避免宣传性语言</li>
                                    </ul>

                                    <h2>具体收录标准</h2>
                                    <h3>1. 游戏相关词条</h3>
                                    <p>游戏相关词条的收录标准：</p>
                                    <ul>
                                        <li><strong>游戏机制：</strong>重要的游戏规则、系统功能</li>
                                        <li><strong>服务器：</strong>具有一定规模和影响力的服务器</li>
                                        <li><strong>版本更新：</strong>重要的版本变更和新增内容</li>
                                        <li><strong>技术教程：</strong>具有普遍适用性的技术指导</li>
                                    </ul>

                                    <h3>2. 人物相关词条</h3>
                                    <p>人物词条的收录标准：</p>
                                    <ul>
                                        <li><strong>开发者：</strong>对游戏发展有重要贡献的人员</li>
                                        <li><strong>社区领袖：</strong>在玩家社区中有重要影响力的人物</li>
                                        <li><strong>内容创作者：</strong>具有广泛影响力的创作者</li>
                                        <li><strong>赛事选手：</strong>在重要赛事中取得优异成绩的选手</li>
                                    </ul>

                                    <h3>3. 事件相关词条</h3>
                                    <p>事件词条的收录标准：</p>
                                    <ul>
                                        <li><strong>重大更新：</strong>对游戏生态有重要影响的更新</li>
                                        <li><strong>重要赛事：</strong>具有广泛影响力的比赛活动</li>
                                        <li><strong>社区事件：</strong>对玩家社区有重要影响的事件</li>
                                        <li><strong>技术突破：</strong>在游戏技术方面的重要进展</li>
                                    </ul>

                                    <h2>不予收录的内容</h2>
                                    <h3>1. 明确不予收录</h3>
                                    <p>以下内容明确不予收录：</p>
                                    <ul>
                                        <li><strong>原创研究：</strong>未经发表或验证的个人理论</li>
                                        <li><strong>广告宣传：</strong>商业推广性质的内容</li>
                                        <li><strong>个人观点：</strong>纯粹的个人意见和评价</li>
                                        <li><strong>琐碎内容：</strong>缺乏知识价值的细微信息</li>
                                    </ul>

                                    <h3>2. 需要谨慎处理</h3>
                                    <p>以下内容需要特别谨慎：</p>
                                    <ul>
                                        <li><strong>争议话题：</strong>需要平衡呈现不同观点</li>
                                        <li><strong>敏感信息：</strong>涉及隐私、安全等内容</li>
                                        <li><strong>时效性内容：</strong>需要定期更新维护</li>
                                        <li><strong>技术细节：</strong>需要专业验证</li>
                                    </ul>

                                    <h2>词条质量要求</h2>
                                    <h3>1. 内容完整性</h3>
                                    <p>词条应提供全面的信息：</p>
                                    <ul>
                                        <li>涵盖主题的主要方面</li>
                                        <li>结构清晰，层次分明</li>
                                        <li>提供必要的背景信息</li>
                                        <li>避免重要信息遗漏</li>
                                    </ul>

                                    <h3>2. 语言规范性</h3>
                                    <p>使用规范的中文表达：</p>
                                    <ul>
                                        <li>语法正确，语句通顺</li>
                                        <li>专业术语使用准确</li>
                                        <li>避免口语化和网络用语</li>
                                        <li>标点符号使用规范</li>
                                    </ul>

                                    <h3>3. 引用充分性</h3>
                                    <p>重要信息应有充分引用：</p>
                                    <ul>
                                        <li>关键事实应有可靠来源</li>
                                        <li>引用信息完整准确</li>
                                        <li>使用权威可靠的来源</li>
                                        <li>避免过度依赖单一来源</li>
                                    </ul>

                                    <h2>特殊处理规则</h2>
                                    <h3>1. 合并与拆分</h3>
                                    <p>词条内容的组织原则：</p>
                                    <ul>
                                        <li><strong>合并：</strong>内容相近或重复的词条应合并</li>
                                        <li><strong>拆分：</strong>内容过多或主题分散的词条应拆分</li>
                                        <li><strong>重定向：</strong>为常见别名创建重定向</li>
                                        <li><strong>消歧义：</strong>为多义词创建消歧义页面</li>
                                    </ul>

                                    <h3>2. 删除标准</h3>
                                    <p>词条可能被删除的情况：</p>
                                    <ul>
                                        <li>内容严重违反收录标准</li>
                                        <li>长期缺乏维护和更新</li>
                                        <li>存在严重的版权问题</li>
                                        <li>内容质量极差且无法改善</li>
                                    </ul>

                                    <h2>审核流程</h2>
                                    <h3>1. 新词条审核</h3>
                                    <p>新词条创建后的审核流程：</p>
                                    <ul>
                                        <li>初步检查是否符合收录标准</li>
                                        <li>内容质量评估</li>
                                        <li>引用来源验证</li>
                                        <li>社区意见征集（如需要）</li>
                                    </ul>

                                    <h3>2. 现有词条维护</h3>
                                    <p>现有词条的维护要求：</p>
                                    <ul>
                                        <li>定期检查内容准确性</li>
                                        <li>更新过时信息</li>
                                        <li>修复错误和问题</li>
                                        <li>根据反馈进行改进</li>
                                    </ul>

                                    <div class="notification is-warning">
                                        <p><strong>重要提示：</strong>本收录标准将根据实际情况进行调整和完善。如有疑问或建议，请通过<a href="/feedback/">反馈渠道</a>与我们联系。</p>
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