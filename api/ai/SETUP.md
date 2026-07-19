# 企业微信 AI 助手 API - 快速配置指南

## 📦 第一步：配置 API Key

### 1. 生成 API Key

使用以下命令生成一个随机的 API Key：

```bash
# Linux/Mac
openssl rand -hex 32

# 或使用 PHP
php -r "echo bin2hex(random_bytes(32));"
```

示例输出：`a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6`

### 2. 编辑配置文件

打开 `includes/config.php` 文件，找到以下代码（约第 20 行）：

```php
// AI 专用 API Keys（用于企业微信智能客服）
if (!defined('AI_API_KEYS')) {
    define('AI_API_KEYS', []);
}
```

将生成的 API Key 填入：

```php
// 单个 API Key
if (!defined('AI_API_KEYS')) {
    define('AI_API_KEYS', 'a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2w3x4y5z6');
}

// 或多个 API Key（数组格式）
if (!defined('AI_API_KEYS')) {
    define('AI_API_KEYS', [
        'key1_for_enterprise_wechat',
        'key2_for_other_ai_bot'
    ]);
}
```

### 3. 保存并验证

保存文件后，访问测试页面验证配置：
```
https://wiki.bgjq.top/api/ai/test.html
```

---

## 🔧 第二步：企业微信插件配置

### 1. 登录企业微信管理后台

访问：https://work.weixin.qq.com/

### 2. 进入应用管理

- 点击「应用管理」
- 选择或创建一个智能客服应用
- 找到「API 插件」或「自定义工具」配置项

### 3. 配置插件信息

按照以下信息填写：

| 配置项 | 填写内容 | 说明 |
|--------|----------|------|
| **插件名称** | `邦国崛起百科助手` | 自定义 |
| **插件描述** | `提供邦国崛起服务器百科内容查询服务` | 自定义 |
| **插件 URL** | `https://wiki.bgjq.top/api/ai` | 您的 API 基础地址 |
| **授权方式** | `Service token / API key` | 选择此项 |
| **位置** | `Header` | 单选选择 |
| **Parameter name** | `X-API-Key` | 固定填写此项 |
| **Service token/API key** | `你的 API Key` | 填写第一步配置的 API Key |

### 4. 配置工具定义（可选）

如果企业微信支持自定义工具定义，可以添加以下 JSON：

```json
{
  "tools": [
    {
      "type": "function",
      "function": {
        "name": "search_wiki",
        "description": "搜索邦国崛起百科文章，获取服务器玩法、规则、活动等信息",
        "parameters": {
          "type": "object",
          "properties": {
            "query": {
              "type": "string",
              "description": "搜索关键词，例如：新手、建国、王战"
            },
            "limit": {
              "type": "integer",
              "description": "返回结果数量，默认 10",
              "default": 10
            }
          },
          "required": ["query"]
        }
      }
    },
    {
      "type": "function",
      "function": {
        "name": "get_article_detail",
        "description": "获取百科文章详情内容",
        "parameters": {
          "type": "object",
          "properties": {
            "slug": {
              "type": "string",
              "description": "文章别名，例如：xinshou-daoyin"
            }
          },
          "required": ["slug"]
        }
      }
    }
  ]
}
```

### 5. 保存并测试

保存配置后，在企业微信智能客服中测试提问：
- "新手怎么玩？"
- "如何建国？"
- "王战是什么时候？"

---

## ✅ 第三步：验证测试

### 方法一：使用内置测试工具

访问：`https://wiki.bgjq.top/api/ai/test.html`

1. 输入 API Key
2. 选择接口（例如：search）
3. 填写参数（例如：q=新手）
4. 点击「发送请求」
5. 查看响应结果

### 方法二：使用 curl 命令测试

```bash
# 测试搜索接口
curl -X GET "https://wiki.bgjq.top/api/ai/search?q=新手&limit=5" \
  -H "X-API-Key: your-api-key-here"

# 测试文章列表接口
curl -X GET "https://wiki.bgjq.top/api/ai/articles?limit=5" \
  -H "X-API-Key: your-api-key-here"

# 测试文章详情接口
curl -X GET "https://wiki.bgjq.top/api/ai/article-detail?id=1" \
  -H "X-API-Key: your-api-key-here"
```

### 方法三：使用 Postman 测试

1. 创建新的 GET 请求
2. URL: `https://wiki.bgjq.top/api/ai/search?q=新手`
3. Headers 中添加：`X-API-Key: your-api-key-here`
4. 发送请求

---

## 🔒 安全配置建议

### 1. HTTPS 强制访问

在 `.htaccess` 或 Nginx 配置中强制使用 HTTPS：

```apache
# Apache .htaccess
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

```nginx
# Nginx
server {
    listen 80;
    server_name wiki.bgjq.top;
    return 301 https://$server_name$request_uri;
}
```

### 2. 请求频率限制

在 Nginx 中配置限流：

```nginx
# 在 http 块中添加
limit_req_zone $binary_remote_addr zone=api_limit:10m rate=10r/s;

# 在 server 块中添加
location /api/ai/ {
    limit_req zone=api_limit burst=20 nodelay;
    
    # 其他配置...
}
```

### 3. 访问日志监控

记录 API 调用日志：

```nginx
location /api/ai/ {
    access_log /var/log/nginx/api_access.log;
    
    # 其他配置...
}
```

---

## 📊 接口性能优化

### 1. 启用缓存

在 `includes/config.php` 中添加缓存配置：

```php
// API 缓存时间（秒）
define('API_CACHE_TIME', 300); // 5 分钟
```

### 2. 数据库索引优化

确保数据库有以下索引（通常已自动创建）：

```sql
-- 文章表索引
ALTER TABLE articles ADD INDEX idx_slug (slug);
ALTER TABLE articles ADD INDEX idx_created_at (created_at);
ALTER TABLE articles ADD INDEX idx_views (views);

-- 全文索引（如果支持）
ALTER TABLE articles ADD FULLTEXT INDEX ft_title_summary (title, summary);
```

---

## 🐛 常见问题排查

### 问题 1：401 未授权错误

**原因**：API Key 未配置或错误

**解决**：
1. 检查 `includes/config.php` 中 `AI_API_KEYS` 是否正确配置
2. 确认请求头中 `X-API-Key` 参数名称正确
3. 确认 API Key 值完全匹配（注意大小写）

### 问题 2：404 未找到错误

**原因**：API 文件路径错误或文件不存在

**解决**：
1. 确认 `api/ai/` 目录存在
2. 确认 API 文件（articles.php, article-detail.php, search.php）存在
3. 检查文件权限（建议 644）

### 问题 3：500 服务器错误

**原因**：数据库连接失败或代码错误

**解决**：
1. 检查数据库配置（`includes/config.php`）
2. 查看服务器错误日志
3. 测试数据库连接

### 问题 4：CORS 跨域错误

**原因**：浏览器安全策略

**解决**：
1. API 已配置 CORS 头，通常无需额外配置
2. 如仍有问题，检查 Nginx/Apache 配置
3. 确保使用 HTTPS 访问

---

## 📞 技术支持

如遇到问题，请检查：
1. 服务器日志：`/var/log/nginx/error.log`
2. PHP 错误日志
3. 数据库连接状态

---

## 📝 附录：完整配置示例

### includes/config.php 完整示例

```php
<?php
if (!defined('CONFIG_INCLUDED')) {
    define('CONFIG_INCLUDED', true);
    
    ini_set('memory_limit', '512M');
    ini_set('max_execution_time', 300);
    
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'wiki');
    define('DB_USER', 'bgjq');
    define('DB_PASS', 'BGJQ1314!');
    
    define('SITE_NAME', '邦国崛起百科');
    define('SITE_URL', 'https://wiki.bgjq.top');
    define('CANONICAL_URL', 'https://wiki.bgjq.top');
    
    // AI 专用 API Keys
    if (!defined('AI_API_KEYS')) {
        define('AI_API_KEYS', 'your-secret-api-key-here');
    }
    
    if (session_status() == PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => true,
            'cookie_samesite' => 'Strict',
            'use_strict_mode' => true
        ]);
    }
    
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
```

---

**配置完成后，您的企业微信智能客服就可以查询百科内容了！** 🎉
