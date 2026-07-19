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
    <meta name="description" content="邦国崛起百科用户编辑准则 - 了解本百科的编辑规范、内容质量标准、行为准则，确保词条内容的准确性和专业性">
    <meta name="keywords" content="用户编辑准则, 编辑规范, 内容标准, 行为准则, 邦国崛起百科, 词条编辑, 内容质量">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="用户编辑准则 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科用户编辑准则，规范编辑行为，确保词条内容的准确性和专业性，维护百科平台的质量标准">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/guidelines/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/guidelines/">
    <title>用户编辑准则 - 邦国崛起百科</title>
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
        "headline": "用户编辑准则 - 邦国崛起百科",
        "description": "邦国崛起百科用户编辑准则，规范编辑行为，确保词条内容的准确性和专业性，维护百科平台的质量标准",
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
                                    <a href="/pages/edit.php?id=guidelines" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">用户编辑准则</h1>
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
                                        <p><strong>欢迎参与编辑：</strong>邦国崛起百科是一个开放协作的百科全书平台。为了确保内容质量和社区和谐，请所有编辑者遵守以下准则。</p>
                                    </div>

                                    <h2>基本原则</h2>
                                    <h3>1. 中立性</h3>
                                    <p>所有词条内容必须保持中立客观的立场：</p>
                                    <ul>
                                        <li>避免个人观点和主观评价</li>
                                        <li>基于可靠来源提供事实信息</li>
                                        <li>平衡呈现不同观点（如存在争议）</li>
                                        <li>使用第三人称叙述</li>
                                    </ul>

                                    <h3>2. 准确性</h3>
                                    <p>确保所有信息的准确性和时效性：</p>
                                    <ul>
                                        <li>引用可靠、权威的来源</li>
                                        <li>及时更新过时信息</li>
                                        <li>核实事实性陈述</li>
                                        <li>标注不确定或待核实的内容</li>
                                    </ul>

                                    <h3>3. 完整性</h3>
                                    <p>提供全面、系统的信息：</p>
                                    <ul>
                                        <li>覆盖主题的主要方面</li>
                                        <li>结构清晰，层次分明</li>
                                        <li>避免过度简化和遗漏重要信息</li>
                                        <li>适当使用分类和标签</li>
                                    </ul>

                                    <h2>内容质量标准</h2>
                                    <h3>1. 语言规范</h3>
                                    <p>使用规范的中文表达：</p>
                                    <ul>
                                        <li>语法正确，语句通顺</li>
                                        <li>避免口语化和网络用语</li>
                                        <li>专业术语使用准确</li>
                                        <li>标点符号使用规范</li>
                                    </ul>

                                    <h3>2. 结构要求</h3>
                                    <p>词条应具备清晰的结构：</p>
                                    <ul>
                                        <li>开头提供概述性介绍</li>
                                        <li>使用分级标题组织内容</li>
                                        <li>段落长度适中，逻辑连贯</li>
                                        <li>适当使用列表、表格等元素</li>
                                    </ul>

                                    <h3>3. 引用规范</h3>
                                    <p>所有重要信息应有可靠来源：</p>
                                    <ul>
                                        <li>优先使用权威出版物和官方网站</li>
                                        <li>避免使用个人博客、论坛等非权威来源</li>
                                        <li>提供完整的引用信息（作者、标题、出版日期等）</li>
                                        <li>标注引用来源的具体位置</li>
                                    </ul>

                                    <h2>编辑行为准则</h2>
                                    <h3>1. 尊重他人</h3>
                                    <p>在编辑和讨论中保持文明礼貌：</p>
                                    <ul>
                                        <li>尊重其他编辑者的贡献</li>
                                        <li>理性讨论，避免人身攻击</li>
                                        <li>遵守社区共识</li>
                                        <li>善意推定他人的编辑意图</li>
                                    </ul>

                                    <h3>2. 协作精神</h3>
                                    <p>积极参与社区协作：</p>
                                    <ul>
                                        <li>欢迎新编辑者的加入</li>
                                        <li>积极回应他人的编辑建议</li>
                                        <li>在编辑摘要中说明修改原因</li>
                                        <li>参与词条质量的讨论和改进</li>
                                    </ul>

                                    <h3>3. 版权意识</h3>
                                    <p>严格遵守版权法规：</p>
                                    <ul>
                                        <li>不复制受版权保护的内容</li>
                                        <li>使用符合许可协议的图片和媒体</li>
                                        <li>标注内容的许可信息</li>
                                        <li>尊重原创作者的权益</li>
                                    </ul>

                                    <h2>禁止行为</h2>
                                    <p>以下行为将受到限制或处罚：</p>
                                    <ul>
                                        <li><strong>破坏性编辑：</strong>故意添加错误信息、删除有效内容</li>
                                        <li><strong>广告宣传：</strong>推广商业产品、服务或个人网站</li>
                                        <li><strong>侵犯隐私：</strong>发布他人隐私信息</li>
                                        <li><strong>恶意攻击：</strong>对其他用户进行人身攻击</li>
                                        <li><strong>版权侵权：</strong>未经授权使用受保护内容</li>
                                        <li><strong>创建垃圾内容：</strong>大量创建低质量词条</li>
                                    </ul>

                                    <h2>编辑流程</h2>
                                    <h3>1. 新词条创建</h3>
                                    <p>创建新词条前请确认：</p>
                                    <ul>
                                        <li>词条主题符合收录标准</li>
                                        <li>有足够的可靠信息来源</li>
                                        <li>不存在重复或相似的词条</li>
                                        <li>使用准确、规范的标题</li>
                                    </ul>

                                    <h3>2. 现有词条编辑</h3>
                                    <p>编辑现有词条时：</p>
                                    <ul>
                                        <li>阅读词条历史和讨论页</li>
                                        <li>在编辑摘要中说明修改内容</li>
                                        <li>重大修改前先在讨论页征求意见</li>
                                        <li>保留有价值的历史内容</li>
                                    </ul>

                                    <h3>3. 争议处理</h3>
                                    <p>遇到编辑争议时：</p>
                                    <ul>
                                        <li>在讨论页理性表达观点</li>
                                        <li>寻求其他编辑者的意见</li>
                                        <li>必要时请求管理员介入</li>
                                        <li>遵守社区共识决策</li>
                                    </ul>

                                    <h2>质量评估</h2>
                                    <p>词条质量评估标准：</p>
                                    <ul>
                                        <li><strong>优秀词条：</strong>内容全面、结构清晰、引用充分</li>
                                        <li><strong>良好词条：</strong>基本信息完整，但需要进一步完善</li>
                                        <li><strong>待改进词条：</strong>存在明显缺陷，需要大幅修改</li>
                                        <li><strong>存疑词条：</strong>内容真实性或中立性存在问题</li>
                                    </ul>

                                    <h2>奖励机制</h2>
                                    <p>为鼓励优质编辑，我们设立以下奖励：</p>
                                    <ul>
                                        <li><strong>优质编辑者：</strong>持续贡献高质量内容的用户</li>
                                        <li><strong>特色词条：</strong>达到优秀标准的词条将获得特别标注</li>
                                        <li><strong>社区贡献奖：</strong>对社区发展有重要贡献的用户</li>
                                    </ul>

                                    <div class="notification is-success">
                                        <p><strong>感谢您的贡献：</strong>每一位编辑者都是邦国崛起百科宝贵的一部分。让我们共同努力，构建一个高质量的知识共享平台！</p>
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