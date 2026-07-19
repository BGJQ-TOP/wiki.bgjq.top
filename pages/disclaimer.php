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
    <meta name="description" content="邦国崛起百科免责声明 - 明确平台责任边界，说明内容准确性、版权归属、使用风险等方面的法律声明">
    <meta name="keywords" content="免责声明, 法律声明, 责任边界, 使用风险, 邦国崛起百科, 版权声明, 法律免责">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="免责声明 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科免责声明，明确平台责任边界和法律义务，为用户提供清晰的使用指引和风险提示">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/disclaimer/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/disclaimer/">
    <title>免责声明 - 邦国崛起百科</title>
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
        "headline": "免责声明 - 邦国崛起百科",
        "description": "邦国崛起百科免责声明，明确平台责任边界和法律义务，为用户提供清晰的使用指引和风险提示",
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
                                    <a href="/pages/edit.php?id=disclaimer" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">免责声明</h1>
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
                                    <div class="notification is-danger">
                                        <p><strong>重要法律声明：</strong>请在使用本百科前仔细阅读本免责声明。继续使用即表示您已理解并接受以下所有条款。</p>
                                    </div>

                                    <h2>总则</h2>
                                    <p>邦国崛起百科（以下简称"本百科"）是一个开放协作的百科全书平台。本百科致力于提供准确、可靠的知识信息，但无法保证所有内容的绝对准确性和完整性。用户在使用本百科内容时应自行判断信息的可靠性。</p>

                                    <h2>内容准确性免责</h2>
                                    <h3>1. 信息准确性</h3>
                                    <p>本百科不保证所有信息的绝对准确性：</p>
                                    <ul>
                                        <li>内容由社区用户共同编辑，可能存在错误或遗漏</li>
                                        <li>信息可能随时间变化而过时</li>
                                        <li>不同编辑者可能对同一事实有不同理解</li>
                                        <li>技术性内容可能存在专业理解差异</li>
                                    </ul>

                                    <h3>2. 使用风险</h3>
                                    <p>用户应自行承担使用风险：</p>
                                    <ul>
                                        <li>基于本百科信息做出的决策风险由用户自行承担</li>
                                        <li>技术指导类内容仅供参考，实际操作需谨慎</li>
                                        <li>游戏相关建议可能因版本更新而失效</li>
                                        <li>服务器配置建议需结合实际情况调整</li>
                                    </ul>

                                    <h2>版权与知识产权</h2>
                                    <h3>1. 用户贡献内容</h3>
                                    <p>用户贡献内容的版权责任：</p>
                                    <ul>
                                        <li>用户应确保其贡献内容不侵犯他人知识产权</li>
                                        <li>本百科不对用户上传内容的版权合法性负责</li>
                                        <li>如发现侵权内容，请及时通过反馈渠道通知我们</li>
                                        <li>本百科将根据相关法律法规处理侵权投诉</li>
                                    </ul>

                                    <h3>2. 第三方内容</h3>
                                    <p>第三方内容的版权声明：</p>
                                    <ul>
                                        <li>本百科可能包含指向第三方网站的链接</li>
                                        <li>对这些网站的内容和隐私政策不承担责任</li>
                                        <li>用户应自行评估第三方内容的可靠性</li>
                                        <li>引用第三方内容时应遵守相关版权规定</li>
                                    </ul>

                                    <h2>服务可用性</h2>
                                    <h3>1. 服务中断</h3>
                                    <p>本百科不保证服务的连续可用性：</p>
                                    <ul>
                                        <li>可能因维护、升级等原因暂时中断服务</li>
                                        <li>不承担因服务中断造成的任何损失</li>
                                        <li>建议用户定期备份重要信息</li>
                                        <li>保留修改或终止服务的权利</li>
                                    </ul>

                                    <h3>2. 内容变更</h3>
                                    <p>本百科保留修改和删除内容的权利：</p>
                                    <ul>
                                        <li>可能根据社区共识修改或删除内容</li>
                                        <li>不保证特定内容的永久存在</li>
                                        <li>用户应自行保存重要信息</li>
                                        <li>重大变更将提前公告</li>
                                    </ul>

                                    <h2>用户行为责任</h2>
                                    <h3>1. 编辑行为</h3>
                                    <p>用户应对其编辑行为负责：</p>
                                    <ul>
                                        <li>确保编辑内容符合相关法律法规</li>
                                        <li>不发布虚假、误导性或有害信息</li>
                                        <li>不进行破坏性编辑或恶意行为</li>
                                        <li>遵守社区编辑准则和行为规范</li>
                                    </ul>

                                    <h3>2. 法律责任</h3>
                                    <p>用户应承担其行为的法律后果：</p>
                                    <ul>
                                        <li>如因用户行为导致法律纠纷，由用户自行承担责任</li>
                                        <li>本百科有权配合司法机关提供相关信息</li>
                                        <li>用户应赔偿因其违法行为给本百科造成的损失</li>
                                        <li>保留追究违法用户法律责任的权利</li>
                                    </ul>

                                    <h2>特殊风险提示</h2>
                                    <h3>1. 技术风险</h3>
                                    <p>技术类内容的特殊风险：</p>
                                    <ul>
                                        <li>服务器配置建议可能不适用于所有环境</li>
                                        <li>插件使用可能存在兼容性问题</li>
                                        <li>技术操作可能造成数据丢失或系统损坏</li>
                                        <li>建议在测试环境中验证后再应用于生产环境</li>
                                    </ul>

                                    <h3>2. 游戏风险</h3>
                                    <p>游戏相关内容的注意事项：</p>
                                    <ul>
                                        <li>游戏策略和建议可能因版本更新而变化</li>
                                        <li>服务器信息可能随时间发生变化</li>
                                        <li>游戏mod使用可能存在风险</li>
                                        <li>建议遵守游戏官方规则和社区规范</li>
                                    </ul>

                                    <h2>免责范围</h2>
                                    <p>在法律法规允许的最大范围内，本百科不承担以下责任：</p>
                                    <ul>
                                        <li>间接损失、附带损失或特殊损失</li>
                                        <li>利润损失、商誉损失或数据丢失</li>
                                        <li>因使用或无法使用本服务造成的损失</li>
                                        <li>第三方行为造成的损失</li>
                                        <li>不可抗力事件造成的损失</li>
                                    </ul>

                                    <h2>法律适用</h2>
                                    <h3>1. 管辖法律</h3>
                                    <p>本免责声明的解释和适用：</p>
                                    <ul>
                                        <li>受中华人民共和国法律管辖</li>
                                        <li>如与本声明相关的法律条款无效，不影响其他条款效力</li>
                                        <li>本百科保留解释和修改本声明的权利</li>
                                        <li>重要变更将在网站显著位置公告</li>
                                    </ul>

                                    <h3>2. 争议解决</h3>
                                    <p>争议解决方式：</p>
                                    <ul>
                                        <li>优先通过友好协商解决争议</li>
                                        <li>协商不成的，提交有管辖权的人民法院诉讼解决</li>
                                        <li>用户同意以电子方式接收法律文书</li>
                                        <li>接受法院的电子送达方式</li>
                                    </ul>

                                    <h2>联系方式</h2>
                                    <p>如对本免责声明有任何疑问，或需要报告问题，请通过以下方式联系我们：</p>
                                    <ul>
                                        <li>反馈渠道：<a href="/feedback/">/feedback/</a></li>
                                        <li>紧急问题：通过网站提供的联系表单</li>
                                        <li>版权投诉：提供详细的权利证明和侵权证据</li>
                                    </ul>

                                    <div class="notification is-warning">
                                        <p><strong>最后更新：</strong>2026年4月2日。本免责声明可能随时更新，请定期查看最新版本。继续使用本百科即表示您接受当时的免责声明条款。</p>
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