# 邦国崛起百科

一个基于HTML+JS+PHP+MariaDB的维基百科系统。

## 技术栈

- 前端：HTML5 + JavaScript + Bulma CSS
- 后端：PHP 7.0+
- 数据库：MariaDB/MySQL

## 项目结构

```
wiki.bgjq.lyizai.top/
├── api/                    # API接口目录
│   └── articles.php       # 文章API
├── css/                    # 样式目录
│   └── bulma.min.css      # Bulma CSS框架
├── includes/               # 核心类库目录
│   ├── Article.php        # 文章模型
│   ├── Database.php       # 数据库类
│   ├── config.php         # 配置文件
│   └── helpers.php        # 辅助函数
├── js/                     # JavaScript目录
│   ├── main.js            # 首页脚本
│   ├── view.js            # 查看文章脚本
│   ├── create.js          # 创建文章脚本
│   ├── edit.js            # 编辑文章脚本
│   └── all.js             # 文章列表脚本
├── pages/                  # 页面目录
│   ├── view.php           # 查看文章页面
│   ├── create.php         # 创建文章页面
│   ├── edit.php           # 编辑文章页面
│   └── all.php            # 文章列表页面
├── index.php               # 首页
├── database.sql            # 数据库初始化脚本
└── .htaccess               # Apache配置文件
```

## 安装步骤

### 1. 数据库配置

首先确保已创建数据库用户 `bgjq`，密码为 `BGJQ1314!`。

然后导入数据库初始化脚本：

```bash
mysql -u bgjq -pBGJQ1314! < database.sql
```

或者在MySQL客户端中执行：

```sql
source d:/编程/Web/wiki.bgjq.lyizai.top/database.sql
```

### 2. 配置Web服务器

确保Apache或Nginx已配置好PHP支持。

将项目根目录设置为Web根目录，或配置虚拟主机指向该目录。

### 3. 访问系统

打开浏览器访问：`http://localhost/` 或你的域名。

## 功能特性

- ✅ 文章浏览
- ✅ 文章创建
- ✅ 文章编辑
- ✅ 版本历史（基础框架已实现）
- ✅ 搜索功能
- ✅ 热门文章展示
- ✅ 分页浏览

## API接口

### 获取文章列表
```
GET /api/articles.php?limit=20&offset=0
```

### 获取单篇文章
```
GET /api/articles.php?slug=文章slug
GET /api/articles.php?id=文章ID
```

### 搜索文章
```
GET /api/articles.php?search=关键词
```

### 创建文章
```
POST /api/articles.php
Content-Type: application/json

{
  "title": "标题",
  "summary": "摘要",
  "content": "内容"
}
```

### 更新文章
```
PUT /api/articles.php?id=文章ID
Content-Type: application/json

{
  "title": "标题",
  "summary": "摘要",
  "content": "内容",
  "edit_summary": "编辑说明"
}
```

### 删除文章
```
DELETE /api/articles.php?id=文章ID
```

## 初始数据

数据库初始化脚本已包含以下示例数据：

- 用户：admin (密码: password)
- 分类：邦国崛起、历史、游戏
- 文章：邦国崛起、新手入门

## 注意事项

1. 确保PHP已启用PDO和PDO_MySQL扩展
2. 确保数据库用户有足够的权限
3. 生产环境请修改默认密码
4. 建议添加用户认证和权限管理
