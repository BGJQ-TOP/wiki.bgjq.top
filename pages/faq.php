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
    <meta name="description" content="邦国崛起百科常见问题解答 - 解答用户关于编辑、使用、技术等方面的常见问题，提供详细的使用指南和问题解决方案">
    <meta name="keywords" content="常见问题, FAQ, 使用指南, 问题解答, 邦国崛起百科, 编辑帮助, 技术支持">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="常见问题 - 邦国崛起百科">
    <meta property="og:description" content="邦国崛起百科常见问题解答，为用户提供编辑、使用、技术等方面的详细指南和问题解决方案">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo CANONICAL_URL; ?>/faq/">
    <link rel="canonical" href="<?php echo CANONICAL_URL; ?>/faq/">
    <title>常见问题 - 邦国崛起百科</title>
    <link rel="icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="shortcut icon" href="/images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="/css/bulma.min.css">
    <link rel="stylesheet" href="/css/wiki.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Schema.org 结构化数据 -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [{
            "@type": "Question",
            "name": "如何注册邦国崛起百科账号？",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "点击页面右上角的'注册'按钮，填写用户名、邮箱和密码即可完成注册。注册后需要验证邮箱才能开始编辑。"
            }
        }, {
            "@type": "Question",
            "name": "如何创建新词条？",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "登录后点击'创建词条'，填写标题、分类和内容。新词条需要经过审核才能发布。"
            }
        }]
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
                                    <a href="/pages/edit.php?id=faq" class="button is-warning">
                                        <span class="icon is-small"><i class="fas fa-edit"></i></span>
                                        <span>编辑</span>
                                    </a>
                                    <?php endif; ?>
                                </div>
                                <h1 class="title">常见问题</h1>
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
                                        <p><strong>欢迎提问：</strong>本页面收集了用户最常遇到的问题和解答。如果您的疑问未在此列出，请通过<a href="/feedback/">反馈渠道</a>联系我们。</p>
                                    </div>

                                    <h2>账户相关</h2>
                                    
                                    <div class="faq-item">
                                        <h3>如何注册邦国崛起百科账号？</h3>
                                        <div class="faq-answer">
                                            <p>点击页面右上角的"注册"按钮，填写以下信息：</p>
                                            <ul>
                                                <li><strong>用户名：</strong>2-20个字符，只能包含字母、数字和下划线</li>
                                                <li><strong>邮箱：</strong>有效的电子邮箱地址，用于验证和找回密码</li>
                                                <li><strong>密码：</strong>至少8个字符，包含字母和数字</li>
                                            </ul>
                                            <p>注册后需要验证邮箱才能开始编辑词条。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>忘记密码怎么办？</h3>
                                        <div class="faq-answer">
                                            <p>在登录页面点击"忘记密码"，输入注册时使用的邮箱地址。系统将发送密码重置链接到您的邮箱，有效期为24小时。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>可以修改用户名吗？</h3>
                                        <div class="faq-answer">
                                            <p>目前不支持直接修改用户名。如果需要更改，请注册新账号并联系我们合并账户数据。</p>
                                        </div>
                                    </div>

                                    <h2>编辑相关</h2>
                                    
                                    <div class="faq-item">
                                        <h3>如何创建新词条？</h3>
                                        <div class="faq-answer">
                                            <p>登录后按照以下步骤创建新词条：</p>
                                            <ol>
                                                <li>点击导航栏中的"创建词条"</li>
                                                <li>填写词条标题（建议使用规范名称）</li>
                                                <li>选择适当的分类</li>
                                                <li>编写词条内容，使用Markdown格式</li>
                                                <li>添加必要的引用来源</li>
                                                <li>提交审核</li>
                                            </ol>
                                            <p>新词条需要经过管理员审核才能发布。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>编辑现有词条需要注意什么？</h3>
                                        <div class="faq-answer">
                                            <p>编辑现有词条时请遵守以下原则：</p>
                                            <ul>
                                                <li>阅读词条历史和讨论页，了解编辑背景</li>
                                                <li>在编辑摘要中说明修改原因</li>
                                                <li>重大修改前先在讨论页征求意见</li>
                                                <li>保持中立客观的立场</li>
                                                <li>引用可靠来源支持重要修改</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>什么是特色词条？如何创建？</h3>
                                        <div class="faq-answer">
                                            <p>特色词条是内容质量达到优秀标准的词条，具有以下特征：</p>
                                            <ul>
                                                <li>内容全面，结构清晰</li>
                                                <li>引用充分，来源可靠</li>
                                                <li>语言规范，表达准确</li>
                                                <li>图片和多媒体内容适当</li>
                                            </ul>
                                            <p>特色词条由社区评选产生，任何用户都可以提名优秀词条参与评选。</p>
                                        </div>
                                    </div>

                                    <h2>内容相关</h2>
                                    
                                    <div class="faq-item">
                                        <h3>哪些内容可以收录在百科中？</h3>
                                        <div class="faq-answer">
                                            <p>邦国崛起百科主要收录以下内容：</p>
                                            <ul>
                                                <li><strong>游戏相关：</strong>邦国崛起、我的世界服务器、MC国战服等</li>
                                                <li><strong>技术教程：</strong>服务器搭建、插件开发等技术内容</li>
                                                <li><strong>文化内容：</strong>玩家社区、赛事活动、创作作品等</li>
                                                <li><strong>重要人物：</strong>开发者、社区领袖、内容创作者等</li>
                                            </ul>
                                            <p>详细收录标准请参考<a href="/standards/">词条收录标准</a>。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>如何为词条添加图片？</h3>
                                        <div class="faq-answer">
                                            <p>目前图片上传功能正在开发中。暂时可以通过以下方式添加图片：</p>
                                            <ul>
                                                <li>使用外部图床服务</li>
                                                <li>确保图片具有合适的版权许可</li>
                                                <li>在词条中注明图片来源</li>
                                                <li>图片大小适中，加载速度快</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>词条被删除怎么办？</h3>
                                        <div class="faq-answer">
                                            <p>如果词条被删除，可能的原因包括：</p>
                                            <ul>
                                                <li>内容不符合收录标准</li>
                                                <li>存在版权问题</li>
                                                <li>内容质量过低</li>
                                                <li>重复创建</li>
                                            </ul>
                                            <p>如有疑问，请通过<a href="/feedback/">反馈渠道</a>联系管理员了解具体原因。</p>
                                        </div>
                                    </div>

                                    <h2>技术相关</h2>
                                    
                                    <div class="faq-item">
                                        <h3>网站无法访问怎么办？</h3>
                                        <div class="faq-answer">
                                            <p>如果遇到网站无法访问的情况，请尝试：</p>
                                            <ul>
                                                <li>刷新页面或清除浏览器缓存</li>
                                                <li>检查网络连接是否正常</li>
                                                <li>稍后再试，可能是临时维护</li>
                                                <li>通过其他设备或网络访问</li>
                                            </ul>
                                            <p>如果问题持续存在，请通过社交媒体或其他渠道联系我们。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>编辑时出现错误怎么办？</h3>
                                        <div class="faq-answer">
                                            <p>编辑过程中遇到技术问题，请：</p>
                                            <ul>
                                                <li>保存编辑内容到本地备份</li>
                                                <li>刷新页面后重新尝试</li>
                                                <li>检查网络连接稳定性</li>
                                                <li>尝试使用其他浏览器</li>
                                                <li>通过反馈渠道报告具体错误信息</li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>支持移动端编辑吗？</h3>
                                        <div class="faq-answer">
                                            <p>网站已针对移动设备进行优化，支持基本的浏览和编辑功能。但为了更好的编辑体验，建议在电脑上使用现代浏览器进行复杂编辑操作。</p>
                                        </div>
                                    </div>

                                    <h2>社区相关</h2>
                                    
                                    <div class="faq-item">
                                        <h3>如何参与社区讨论？</h3>
                                        <div class="faq-answer">
                                            <p>目前社区讨论主要通过以下方式进行：</p>
                                            <ul>
                                                <li>词条讨论页：针对具体词条的讨论</li>
                                                <li>用户讨论页：用户之间的交流</li>
                                                <li>管理员公告：重要事项的通知</li>
                                                <li>反馈渠道：问题建议的集中反馈</li>
                                            </ul>
                                            <p>请遵守社区行为准则，文明参与讨论。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>发现错误内容如何报告？</h3>
                                        <div class="faq-answer">
                                            <p>发现错误内容时，您可以：</p>
                                            <ul>
                                                <li>直接编辑修正（如果您有编辑权限）</li>
                                                <li>在词条讨论页指出问题</li>
                                                <li>通过反馈渠道报告具体问题</li>
                                                <li>联系相关领域的管理员</li>
                                            </ul>
                                            <p>请提供具体的错误信息和修正建议。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>如何成为管理员？</h3>
                                        <div class="faq-answer">
                                            <p>管理员由社区选举产生，主要考虑以下因素：</p>
                                            <ul>
                                                <li>编辑贡献的数量和质量</li>
                                                <li>社区参与度和影响力</li>
                                                <li>专业知识和责任感</li>
                                                <li>遵守社区准则的记录</li>
                                            </ul>
                                            <p>有兴趣的用户可以表达意愿并参与社区服务。</p>
                                        </div>
                                    </div>

                                    <h2>版权与法律</h2>
                                    
                                    <div class="faq-item">
                                        <h3>百科内容的使用许可是什么？</h3>
                                        <div class="faq-answer">
                                            <p>邦国崛起百科采用<strong>知识共享署名-相同方式共享4.0国际许可协议</strong>（CC BY-SA 4.0）。这意味着您可以：</p>
                                            <ul>
                                                <li>自由分享和传播内容</li>
                                                <li>修改和创作衍生作品</li>
                                                <li>商业使用</li>
                                            </ul>
                                            <p>但需要遵守署名和相同方式共享的要求。详细条款请参考<a href="/license/">知识共享协议</a>。</p>
                                        </div>
                                    </div>

                                    <div class="faq-item">
                                        <h3>发现侵权内容怎么办？</h3>
                                        <div class="faq-answer">
                                            <p>如果您发现侵权内容，请通过<a href="/feedback/">反馈渠道</a>报告，并提供以下信息：</p>
                                            <ul>
                                                <li>侵权内容的具体位置</li>
                                                <li>原始版权信息</li>
                                                <li>您的联系方式</li>
                                                <li>相关权利证明</li>
                                            </ul>
                                            <p>我们将在收到报告后及时处理。</p>
                                        </div>
                                    </div>

                                    <div class="notification is-success">
                                        <p><strong>需要更多帮助？</strong>如果您的疑问未在此解答，请通过<a href="/feedback/">反馈渠道</a>联系我们，我们将尽快为您提供帮助。</p>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const faqItems = document.querySelectorAll('.faq-item h3');
            faqItems.forEach(item => {
                item.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    answer.style.display = answer.style.display === 'none' ? 'block' : 'none';
                });
            });
        });
    </script>
</body>
</html>