-- 创建数据库
CREATE DATABASE IF NOT EXISTS wiki DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE wiki;

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 邀请码表
CREATE TABLE IF NOT EXISTS invite_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(100) NOT NULL UNIQUE,
    created_by INT NOT NULL,
    used_by INT,
    is_used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    used_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (used_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章表
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL UNIQUE,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    summary LONGTEXT,
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    views INT DEFAULT 0,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章版本历史表
CREATE TABLE IF NOT EXISTS article_revisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    summary LONGTEXT,
    editor_id INT,
    edit_summary VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (editor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 分类表
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章分类关联表
CREATE TABLE IF NOT EXISTS article_categories (
    article_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (article_id, category_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 插入初始数据
INSERT IGNORE INTO users (username, password_hash, email, is_admin) VALUES
('admin', '$2y$10$CHANGE_ME_GENERATE_WITH_password_hash', 'admin@example.com', TRUE);

INSERT IGNORE INTO categories (name, slug, description) VALUES
('邦国崛起', 'bangguo-jueqi', '关于邦国崛起服务器的相关内容'),
('玩家指南', 'wanjia-zhinan', '玩家入门和进阶指南'),
('玩法教程', 'wanfa-jiaocheng', '详细的玩法教程'),
('服务器信息', 'fuwuqi-xinxi', '服务器相关信息'),
('规则', 'guize', '服务器规则和规范'),
('活动', 'huodong', '服务器活动信息');

INSERT IGNORE INTO articles (title, slug, content, summary, author_id) VALUES
('邦国崛起 - 玩家指南', 'bangguo-jueqi-wanjia-zhinan', '<h1>邦国崛起 - 玩家指南</h1><p>欢迎来到邦国崛起服务器🎉</p><p>本服务器融合了SLG，Nodes，国家模拟等玩法，具有较高的自由度</p><p>💻PC用户可在文档左侧目录找到想要查阅的内容！</p><p>📱手机用户可从右侧按钮找到目录！</p><p>如未查询到需要的内容可使用搜索🔍功能！</p><h2>目录</h2><ul><li>新手导引</li><li>进阶教程</li><li>领土开拓&规划指引</li><li>玩家行为禁止清单</li><li>特殊活动</li><li>您知道吗</li><li>玩家建议</li><li>已知bug</li><li>更新日志</li></ul><h2>联系方式</h2><p>服务器答疑Q群：1055829026</p><p>服务器kook聊天组：https://kook.vip/5fNDK2</p>', '邦国崛起玩家指南', 1),
('新手导引', 'xinshou-daoyin', '<h1>新手导引</h1><p>第一次玩？本服务器需要 minecraft java 1.21.4的客户端才能游玩，所以请使用任意启动器启动此版本的minecraft，并在多人游戏菜单中输入服务器地址bgjq.simpfun.cn即可进入服务器</p><p>[详细教程]*在游戏社群的群文件内有提供兼容的手机端/电脑端启动器和整合包</p><h2>身份验证</h2><p>为了维护服务器良好环境，我们引入了[简幻通]作为玩家身份验证程序</p><p>首次进入服务器时，您需要使用手机微信扫描手中的二维码，绑定后即可畅玩邦国崛起服务器</p><h2>快速入门</h2><p>请注意：我们有一份玩家行为禁止清单，如果您的行为被包含在内，我们将会ban掉您的帐号。</p><p>邦国的核心指令是 /u，您也可以右键邦国疆域地图打开GUI菜单来快速使用邦国命令</p><p>游戏开始时，你的身份为流民，将会默认被传送到一块无主区域。您可以加入一个现有的国家，或手持9个铁锭通过/u create <邦国名>来创建您的邦国</p><p>*推荐萌新玩家直接加入一个现有的国家，或在充分了解规则后建国</p><p>*当前邦国仅可在11:00-22:00创建</p><h2>邦国核心</h2><p>邦国创建时核心在建国点Y+9的位置生成，每分钟增加1点生命值，最大1000生命值，您应当妥善保护好邦国核心不被攻击。</p><h2>聊天</h2><p>当你加入/创建了一个国家，你的消息将只在邦国内可见。如需使所有玩家可见，您需要发送/c <消息>格式的消息。</p><h2>其他</h2><p>现在，你已经基本了解邦国崛起的大致内容了，enjoy your game！</p><p>你也可以跳转到进阶教程进一步了解邦国功能。</p><p>此外，还有一份牢玩家撰写的新手帮助，仅供参考</p><p>*本服务器仅在主世界死亡才不会掉落背包内物品</p><p>还有一件事，这里有一份快速排障解答，在这里你可以找到一些问题的答案</p><p>*服务器不限制辅助类mod，在不影响游戏环境的前提下您可以随意安装，不会被封禁</p>', '新手入门详细指南', 1),
('进阶教程', 'jinjie-jiaocheng', '<h1>进阶教程</h1><h2>身份验证</h2><p>为了维护服务器良好环境，我们引入了 [简幻通] 作为玩家身份验证程序</p><p>首次进入服务器时，您需要使用手机微信扫描手中的二维码，绑定后即可畅玩邦国崛起服务器</p><p>此后登陆时只需要使用手机微信扫描二维码即可，无需输入复杂的密码</p><p>如果登录异常，请查看Q&A文档</p><h2>关于邦国</h2><h3>邦国命令</h3><p>与邦国相关的命令如下表所示：</p><table><tr><th>命令</th><th>介绍</th></tr><tr><td>/u</td><td>打开游戏内邦国命令列表</td></tr><tr><td>/u info <邦国名称></td><td>查看邦国信息</td></tr><tr><td>/u list</td><td>查看所有邦国</td></tr><tr><td>/u map</td><td>获取疆域范围地图</td></tr><tr><td>/u create <邦国名></td><td>建国</td></tr><tr><td>/u claimmode</td><td>切换手动/自动占领疆土</td></tr><tr><td>/u guest leave</td><td>主动脱离访客身份</td></tr><tr><td>/u contribute <金锭 | 钻石> <数量></td><td>向国库上贡（CD:24h）</td></tr><tr><td>/u treasury</td><td>查看邦国国库</td></tr><tr><td>/u buffs</td><td>查看邦国激活的科技</td></tr><tr><td>/u return</td><td>传送至邦国王城</td></tr><tr><td>/u kick <国民></td><td>驱逐国民（CD:1min）</td></tr><tr><td>/u joinmode<开放 | 仅邀请></td><td>设置加入模式</td></tr><tr><td>/u shield <on | off> <小时数></td><td>设置邦国护盾</td></tr><tr><td>/u tech</td><td>打开邦国科技菜单</td></tr><tr><td>/u wish</td><td>打开邦国祈愿菜单</td></tr><tr><td>/u profession <set | upgrade></td><td>册封国民职业</td></tr><tr><td>/u restore</td><td>恢复当前疆土民心</td></tr><tr><td>/u invite</td><td>邀请玩家加入邦国</td></tr><tr><td>/u declaration <内容></td><td>设置邦国宣言</td></tr><tr><td>/u guest <add | remove | list><玩家名></td><td>管理邦国访客</td></tr><tr><td>/u capitalprotection <on | off></td><td>开关王城区块保护状态</td></tr><tr><td>/u diplomacy <邦国名|ALL> <交互|访问|拒绝></td><td>设置外交权限</td></tr><tr><td>/u upgrade <国民上限 | 职业上限></td><td>升级邦国上限</td></tr><tr><td>/u disband</td><td>解散邦国（CD:1h）</td></tr><tr><td>/u promote<国民></td><td>册封大臣</td></tr><tr><td>/u demote <国民></td><td>罢免大臣</td></tr><tr><td>/u move</td><td>迁移邦国王城（CD:12h）</td></tr><tr><td>/u rename<新名称></td><td>更改邦国名称</td></tr><tr><td>/u transfer <国民></td><td>禅让君主之位</td></tr><tr><td>/u title <国民> <自定义头衔></td><td>册封国民头衔</td></tr><tr><td>/u war <邦国名></td><td>对一个邦国宣战</td></tr><tr><td>/u unclaim</td><td>放弃脚下区块领土</td></tr></table><p>*部分指令只有大臣及以上才能使用</p><h3>邦国护盾（领土保护）</h3><p>为您的邦国开启护盾，免受外敌侵扰！ 于此同时您将不得开拓新的疆域</p><p>开启护盾 每小时需要消耗对应领土5小时 领地[Xmin-Xmax,Zmin-Zmax]围成的矩形区域的收入</p><p>以下情况护盾将无法开启，请特别注意：</p><ul><li>邦国成员数量超过能容纳的数量</li><li>护盾超时/手动关闭 的 30分钟内（冷却CD）</li><li>领土 长宽比 > 2</li><li>没有足够的国库资源</li><li>王战区域的王战期间（可以开但是不生效）</li></ul><h3>关于忠诚度</h3><p>九转wans：我保留了大部分原版mc的原汁原味，但是我添加了一部分，我觉得添加了会随着时间与区域减少的领土忠诚度机制，才知道你玩的是邦国崛起</p><p>邦国的存续需要玩家的持续经营，领土也是如此</p><p>每过5分钟，你的邦国将会计算忠诚度是否应该下降</p><h4>忠诚度计算方法</h4><table><tr><th>领地区块不接壤面数</th><th>减少概率</th></tr><tr><td>0</td><td>0%</td></tr><tr><td>1</td><td>10%</td></tr><tr><td>2</td><td>35%</td></tr><tr><td>3</td><td>75%</td></tr><tr><td>4</td><td>100%</td></tr></table><table><tr><th>领土所在区域</th><th>单次减少数值</th></tr><tr><td>核心疆域</td><td>6%</td></tr><tr><td>内陆邦畿</td><td>5%</td></tr><tr><td>开拓边疆</td><td>4%</td></tr><tr><td>纷争之地</td><td>3%</td></tr><tr><td>远征前线</td><td>2%</td></tr><tr><td>失落蛮荒</td><td>1%</td></tr></table><p>建议邦国领土实心，减少忠诚度消耗，内陆领土不会降低忠诚度，同时注意将邦国核心放于实心领土中心，避免被敌方占领</p><p>Tips：王城区块忠诚度归0 会直接触发灭国</p><h4>如何恢复？</h4><p>您可以通过亲身巡察忠诚度低的区域来提高区块忠诚度</p><p>您也可以通过使用指令 /u restore 恢复忠诚度</p><p>Tips：指令恢复时，每1%的忠诚度 需要消耗0.5小时对应区块的领土收入</p><h3>疆域地图</h3><p>您可以使用上方命令获得一个实时查看以您为中心 15x15 区块的疆域势力小地图</p><p>Tips:使用快捷键 F3+G 调出区块边界信息可以更好的确定区块边界</p><h3>GUI菜单</h3><p>当你手持疆域地图时，你可以右键它打开GUI菜单，操作更快捷</p><p>*懒狗wans时不时就会加一些东西</p><h3>邦国增益</h3><h4>邦国科技（全体增益）</h4><p>通过领土收入或国民上供 (/u contribute)  为本国所有国民兑换增益效果</p><h4>职业 (单人增益)</h4><p>在建国2小时后，君主或大臣 (创建者/管理) 可以 从国库花费5钻石分配国民特定职业，职业设置后默认效果为1级，设置职业24小时后，可以消耗50钻石升级国民的增益等级至2级</p><p>每个职业的名称和对应的效果如下表所示：</p><table><tr><th>职业</th><th>效果</th><th>效果介绍</th></tr><tr><td>斥候</td><td>迅捷 (Speed)</td><td>迅捷(1级对应原版2级，2级对应原版5级)</td></tr><tr><td>工匠</td><td>急迫 (Haste)</td><td>急迫</td></tr><tr><td>狂战士</td><td>力量 (Strength)</td><td>力量</td></tr><tr><td>守护者</td><td>抗性提升 (Resistance)</td><td>抗性提升</td></tr><tr><td>飞跃者</td><td>跳跃提升 (Jump Boost)</td><td>跳跃提升(1级对应原版3级，2级对应原版5级)</td></tr><tr><td>牧师</td><td>生命恢复 (Regeneration)</td><td>生命恢复</td></tr><tr><td>征服者</td><td>领土掠夺者 (Territory Raider)</td><td>圈地更快</td></tr></table><h3>关于占领</h3><p>一句话总结：以王城为中心，一层一层地向外\"画方\"，保持领土的规整和紧凑，避免出现\"贪吃蛇\"等，以保持更高开拓速度</p>', '进阶教程', 1),
('领土开拓&规划指引', 'lingtu-kaituo-guihua-zhiyin', '<h1>领土开拓&规划指引</h1><p>为了高效扩张，您应该遵循以下策略，具体算法细则可查看 占领细则：</p><h2>1 保持领土紧凑，避免“贪吃蛇”</h2><p>始终让你的国家版图趋近于实心正方形。这是最重要的一点。</p><p>做法： 优先填满现有领土边界上的\"凹陷处\"，而不是一直向一个方向延伸。想象你在扩大一个正方形，而不是在画一条线。不规则的领土形状是后期扩张速度缓慢的罪魁祸首。</p><h2>2 利用“邻接加成”最大化扩张效率</h2><p>尽可能让你占领的每一块新土地都能享受到速度加成。</p><p>规划好扩张路径，确保新区块至少与你现有的2块地相连，这样就能获得2倍速。优先选择那些被你的领土三面合围的区块，以获取最大的3倍速加成。</p><p>多个玩家可以使用交替法始终保持2邻接区块，以最大化开拓效率</p><h2>3 合理规划王城（首都）位置</h2><p>王城最好位于你计划发展区域的中心，大批量远距离开拓可考虑迁移王城。</p><p>从王城向四周进行扩张。如果你的王城位置很偏，那么向远离王城一侧扩张时会受到严重的“距离惩罚”。在国家发展到一定阶段后，可以考虑使用 /u move 将王城迁移，以辐射到需要新开拓的区域。</p><h2>4 使用buff加成</h2><p>使用邦国科技/职业 获得 开拓速度加成buff</p>', '领土开拓规划指引', 1),
('玩家行为禁止清单', 'wanjia-xingwei-jinzhi-qingdan', '<h1>玩家行为禁止清单</h1><p>为了保护邦国崛起服务器环境的稳定与和谐，针对以下恶劣行为，我们将会做出严肃处理。</p><table><tr><th>行为</th><th>处罚方式</th></tr><tr><td>恶俗</td><td>服务器封禁</td></tr><tr><td>辱骂</td><td>服务器禁言</td></tr><tr><td>捏造事实，引发对立</td><td>服务器封禁 | 服务器禁言</td></tr><tr><td>涉政</td><td>服务器封禁</td></tr><tr><td>刷屏</td><td>服务器禁言</td></tr><tr><td>恶意举报</td><td>服务器封禁</td></tr><tr><td>pvp开挂</td><td>服务器封禁</td></tr></table>', '玩家行为禁止清单', 1),
('特殊活动', 'teshu-huodong', '<h1>特殊活动</h1><h2>王战</h2><p>每周六晚19:00 开启王战， 王战分为准备时间和正式时间</p><p>在整个王战流程中(准备时间+正式时间)中 ,  [内陆邦畿] 和 [核心疆域] (即区块X&Z在[-128,127])  不再判断护盾情况，无论邦国是否开启护盾，都能够正常触发被占领</p><p>王战流程开始后 每分钟根据 [核心疆域] 中(即区块X&Z在[-64,63]) 各个邦国占领的领土数量 累计积分</p><p>王战流程结束后，奖励根据积分数按比例放置在箱子，刷新至邦国王城附近的地面上，粒子效果突出展示</p><p>您可以随时通过 /e 指令查看王战积分信息</p><h2>荒野秘藏</h2><p>该活动会随机在地图中所有未占领的地方 生成出箱子，坐标和奖励将在公屏显示，请注意</p><p>宝箱内容只有一份，先到先得哦~</p><h2>开荒拓野</h2><p>该活动开始后，会计算邦国的 增量 区块占领数量，根据增量按比例瓜分奖池奖励</p><h2>空投</h2><p>该活动会随机在地图中所有未占领的地方 选择位置，坐标和奖励将在公屏显示</p><p>与荒野秘藏的不同之处在于，空投将在倒计时结束后发放，因此风险更高，但发放的物资也会更珍贵</p><h2>邦国崛起-测试</h2><p>有时我们会开展一些测试项目，用于实验各种变动对于邦国崛起服务器的影响</p><p>对于参与测试的玩家，我们会通过挖掘钻石以获取积分的方法来发放参与实验的奖励。您可以使用/s来打开积分兑换菜单，兑换实验奖励</p><p>注意：您在邦国崛起测试活动获取的钻石需要在测试服务器关闭前兑换为积分，因测试项目关闭导致的无法兑换积分的情况，邦国崛起项目组概不负责</p>', '特殊活动介绍', 1),
('您知道吗', 'nin-zhidao-ma', '<h1>您知道吗</h1><ol><li>在Minecraft中，一个区块的大小为16x16格</li><li>可以按F键将疆域地图放置于副手 手持实在是太挡画面了</li><li>Simple Voice Chat为范围语音mod，可创建group实现跨国语音功能</li><li>服务器使用的核心是folia，这会提高服务器性能，但也导致了一些原版特性被修复</li><li>击败对手你会获得他的头颅</li><li>腐竹说他要给群友发黑丝照片</li><li>由于一些原因，服务器可能会重启，此时你会被传送到登陆服务器，当服务器重新启动，如果你仍然滞留在登陆服务器，您可以使用/server main重新加入游戏服务器</li><li>有一个非官方的史书，记载了很多东西</li><li>邦国最大人数 取 占领区块数量的立方根整数部分，领土数越多，最大人数越大</li><li>服务器启用了关于矿车的实验性功能，现在矿车的最大速度为24</li><li>地狱没开死亡不掉落？！</li><li>君主可通过一些操作改名强制遣返旁观玩家</li></ol>', '您知道吗', 1),
('玩家建议', 'wanjia-jianyi', '<h1>玩家建议</h1><p>from 偷袭贪吃蛇得手（毁灭1.5k+飞地）的某不知名人士</p>', '玩家建议', 1),
('已知bug', 'yizhi-bug', '<h1>已知bug</h1><ol><li>wans2022还活着</li><li>倒着开船无法开拓</li><li>初始装备发放错误</li><li>反作弊抽风</li><li>被水流冲击会导致卡位</li><li>游泳时概率性拉回</li><li>莫名其妙突然拉回</li><li>疆域地图异常</li><li>更新后旧疆域地图失效</li><li>疆域地图状态刷新范围错误</li><li>手持地图重新上线时会移除疆域地图</li><li>乘坐高速矿车下车后矿车呈现量子态 实验性规则所致</li><li>乘坐矿车接近/进入地狱传送门后导致玩家呈现量子态 就是没在地狱也没在主世界，人在登录服但显示人在主服</li><li>在特殊状态下，玩家可非法交互特定方块</li></ol>', '已知bug', 1),
('更新日志', 'gengxin-rizhi', '<h1>更新日志</h1><h2>[25H3] 服务器更新</h2><p>更新：开放地狱维度</p><h2>[25.8.21] 服务器更新</h2><p>更新： 访客模式下对末影珍珠豁免</p><p>不祥之兆效果 在跨领土所有权时自动失效</p><p>不祥之兆效果 无法在访问权限下生效</p><p>宣战系统改进</p><p>修复： /u invite 的状态管理问题，不允许在accept时间范围重复邀请</p><h2>[25.8.16] 服务器更新</h2><p>更新： 删除语音插件</p><p>更新邦国称号，邦国君主可以设置国家称号（用于多国联盟/组织标记）</p><p>支持玩家头顶显示名称（内容与聊天栏一致）</p><h2>[25.8.14] 服务器更新</h2><p>更新： 优化 死亡信息，不显示自定义武器名称</p><p>优化 掉落头颅 增加击杀的具体时间</p><p>修复： /f 状态显示 /g 模式下退出重进的状态处理问题</p><h2>[25.8.13] 服务器更新</h2><p>更新： 邦国上供取消24小时建国限制，当日上限数量=邦国24小时所有领土收入</p><p>增加宣战功能，宣战要求邦国领土邻接+敌对国有至少1名成员在线+100钻石，准备时长10分钟，战斗时长120分钟</p><p>修复: 王城区块保护对国民无效的问题</p><p>展示框可在访问状态下取出物品的问题</p><p>在部分场景下岩浆绕过领土保护判断</p><h2>[25.8.11] 服务器更新</h2><p>更新： 开疆拓野活动将自动增加领土开拓者III BUFF</p><p>绑定诅咒的装备将在死亡时自动脱下，放置于背包，如果背包已满将会被丢弃到地上</p><p>邦国 忠诚度减少 从 核心到边缘 分别速率 6%,5%,4%,3%,2%,1%</p><p>失落蛮荒战争消耗 x4，其余地区x2</p><p>优化 /u info , /u list 的显示</p><p>邦国特产 基数 经验瓶 x4，其余x2</p><p>怪物上限 x2</p><p>修复: 当职业槽位 >=8 时， 设置相同职业将会导致被替换的问题</p>', '更新日志', 1),
('服务器规则', 'fuwuqi-guize', '<h1>服务器规则</h1><p>为了维护良好的游戏环境，请所有玩家遵守以下规则。</p><h2>基本规则</h2><ul><li>尊重其他玩家，不得人身攻击</li><li>不得使用外挂或作弊程序</li><li>不得恶意破坏游戏平衡</li><li>遵守游戏内各项规定</li></ul><h2>聊天规范</h2><ul><li>禁止发布违法违规内容</li><li>禁止恶意刷屏</li><li>禁止发布广告</li></ul><h2>处罚措施</h2><p>违反规则的玩家将视情节轻重受到以下处罚：</p><ul><li>口头警告</li><li>禁言（1-7天）</li><li>临时封禁（7-30天）</li><li>永久封禁</li></ul>', '服务器规则', 1),
('常见问题', 'changjian-wenti', '<h1>常见问题</h1><h2>如何加入服务器？</h2><p>请加入服务器QQ群（1055829026），查看群公告获取服务器地址和相关信息。</p><h2>游戏需要什么配置？</h2><p>游戏支持PC和手机端，配置要求不高，主流设备都可以流畅运行。</p><h2>如何创建国家？</h2><p>新手玩家建议先加入现有国家学习，熟悉游戏后可以申请创建新国家。</p><h2>遇到问题找谁？</h2><p>可以在QQ群或KOOK聊天组提问，管理员和热心玩家会帮助您。</p>', '常见问题解答', 1);

-- 文章权限表
CREATE TABLE IF NOT EXISTS article_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NOT NULL,
    can_edit BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_article_user (article_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 关联文章分类
INSERT IGNORE INTO article_categories (article_id, category_id) VALUES
(1, 1), (1, 2),
(2, 2),
(3, 3),
(4, 3),
(5, 5),
(6, 6),
(7, 4),
(8, 4),
(9, 4),
(10, 4),
(11, 5),
(12, 4);
