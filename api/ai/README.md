# AI 专用 API 接口文档

为企业微信智能客服助手提供的只读数据查询接口。

## 快速开始

### 1. 配置 API Key

在 `includes/config.php` 文件中添加 API Key：

```php
// 单个 API Key
define('AI_API_KEYS', 'your-secret-api-key-here');

// 或多个 API Key
define('AI_API_KEYS', ['key1', 'key2', 'key3']);
```

**建议**：使用强随机字符串作为 API Key，例如：
```bash
# 生成随机 API Key
openssl rand -hex 32
```

### 2. 接口列表

所有接口都需要在 HTTP 请求头中携带 API Key：
```
X-API-Key: your-secret-api-key-here
```

---

## 接口详情

### 1. 获取文章列表

**接口**: `GET /api/ai/articles`

**参数**:
- `limit` (可选): 每页数量，默认 20，最大 100
- `offset` (可选): 偏移量，默认 0
- `category` (可选): 分类 slug，按分类筛选

**示例**:
```bash
curl -X GET "https://wiki.bgjq.top/api/ai/articles?limit=10&offset=0" \
  -H "X-API-Key: your-secret-api-key-here"
```

**响应**:
```json
{
  "success": true,
  "data": {
    "articles": [
      {
        "id": 1,
        "title": "邦国崛起 - 玩家指南",
        "slug": "bangguo-jueqi-wanjia-zhinan",
        "content": "<h1>邦国崛起 - 玩家指南</h1>...",
        "summary": "邦国崛起玩家指南",
        "author_id": 1,
        "author_name": "admin",
        "created_at": "2024-01-01 00:00:00",
        "updated_at": "2024-01-01 00:00:00",
        "views": 100
      }
    ],
    "pagination": {
      "total": 50,
      "limit": 10,
      "offset": 0,
      "has_more": true
    }
  }
}
```

---

### 2. 获取文章详情

**接口**: `GET /api/ai/article-detail`

**参数** (二选一):
- `id`: 文章 ID
- `slug`: 文章别名

**示例**:
```bash
# 通过 ID 查询
curl -X GET "https://wiki.bgjq.top/api/ai/article-detail?id=1" \
  -H "X-API-Key: your-secret-api-key-here"

# 通过 slug 查询
curl -X GET "https://wiki.bgjq.top/api/ai/article-detail?slug=bangguo-jueqi-wanjia-zhinan" \
  -H "X-API-Key: your-secret-api-key-here"
```

**响应**:
```json
{
  "success": true,
  "data": {
    "article": {
      "id": 1,
      "title": "邦国崛起 - 玩家指南",
      "slug": "bangguo-jueqi-wanjia-zhinan",
      "content": "<h1>邦国崛起 - 玩家指南</h1>...",
      "summary": "邦国崛起玩家指南",
      "author_id": 1,
      "author_name": "admin",
      "created_at": "2024-01-01 00:00:00",
      "updated_at": "2024-01-01 00:00:00",
      "views": 100,
      "categories": [
        {
          "id": 1,
          "name": "邦国崛起",
          "slug": "bangguo-jueqi",
          "description": "关于邦国崛起服务器的相关内容"
        }
      ]
    }
  }
}
```

---

### 3. 搜索文章

**接口**: `GET /api/ai/search`

**参数**:
- `q` (必填): 搜索关键词
- `limit` (可选): 返回数量，默认 10，最大 50

**示例**:
```bash
curl -X GET "https://wiki.bgjq.top/api/ai/search?q=新手导引&limit=10" \
  -H "X-API-Key: your-secret-api-key-here"
```

**响应**:
```json
{
  "success": true,
  "data": {
    "query": "新手导引",
    "articles": [
      {
        "id": 2,
        "title": "新手导引",
        "slug": "xinshou-daoyin",
        "content": "<h1>新手导引</h1>...",
        "summary": "新手入门详细指南",
        "author_id": 1,
        "author_name": "admin",
        "created_at": "2024-01-01 00:00:00",
        "updated_at": "2024-01-01 00:00:00",
        "views": 200
      }
    ],
    "total": 1
  }
}
```

---

## 错误响应

### 401 未授权
```json
{
  "success": false,
  "error": "unauthorized",
  "message": "无效的 API Key 或未提供认证信息"
}
```

### 400 请求错误
```json
{
  "success": false,
  "error": "bad_request",
  "message": "缺少必要参数：id 或 slug"
}
```

### 404 未找到
```json
{
  "success": false,
  "error": "not_found",
  "message": "文章不存在"
}
```

### 500 服务器错误
```json
{
  "success": false,
  "error": "internal_error",
  "message": "服务器内部错误：数据库连接失败"
}
```

---

## 企业微信插件配置

### 配置信息

1. **插件名称**: 邦国崛起百科助手
2. **插件描述**: 提供邦国崛起服务器百科内容查询服务
3. **插件 URL**: `https://wiki.bgjq.top/api/ai`
4. **授权方式**: Service token / API key
5. **位置**: Header
6. **Parameter name**: `X-API-Key`
7. **Service token/API key**: `your-secret-api-key-here`

### 工具定义（可选）

如果需要定义具体的工具函数，可以使用以下配置：

```json
{
  "tools": [
    {
      "type": "function",
      "function": {
        "name": "search_articles",
        "description": "搜索百科文章",
        "parameters": {
          "type": "object",
          "properties": {
            "query": {
              "type": "string",
              "description": "搜索关键词"
            },
            "limit": {
              "type": "integer",
              "description": "返回数量，默认 10"
            }
          },
          "required": ["query"]
        }
      }
    },
    {
      "type": "function",
      "function": {
        "name": "get_article",
        "description": "获取文章详情",
        "parameters": {
          "type": "object",
          "properties": {
            "id": {
              "type": "integer",
              "description": "文章 ID"
            },
            "slug": {
              "type": "string",
              "description": "文章别名"
            }
          }
        }
      }
    }
  ]
}
```

---

## 安全建议

1. **使用 HTTPS**: 确保 API 通过 HTTPS 访问，防止 API Key 泄露
2. **定期更换**: 定期更换 API Key
3. **权限隔离**: AI API Key 只读权限，不能修改数据
4. **监控访问**: 记录 API 调用日志，监控异常访问
5. **限流保护**: 建议配置请求频率限制（可在 Nginx 层配置）

---

## Nginx 限流配置示例

```nginx
# 在 server 块中添加
limit_req_zone $binary_remote_addr zone=api_limit:10m rate=10r/s;

location /api/ai/ {
    limit_req zone=api_limit burst=20 nodelay;
    
    # 其他配置...
}
```

---

## 常见问题

### Q: API Key 在哪里配置？
A: 在 `includes/config.php` 文件中，通过 `AI_API_KEYS` 常量配置。

### Q: 支持多个 API Key 吗？
A: 支持，可以配置为数组：`define('AI_API_KEYS', ['key1', 'key2']);`

### Q: 如何测试接口？
A: 使用 curl 命令或 Postman 等工具，携带 `X-API-Key` 请求头进行测试。

### Q: 搜索功能不支持全文搜索怎么办？
A: 接口会自动回退到简单的 LIKE 查询，无需额外配置。

---

## 技术支持

如有问题，请联系管理员或查看服务器文档。
