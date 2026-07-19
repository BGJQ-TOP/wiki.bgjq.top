<?php
/**
 * AI 专用接口 - 获取文章详情
 * 为企业微信智能客服助手提供只读数据访问
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/Database.php';
require_once __DIR__ . '/../../includes/helpers.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

function validateApiKey() {
    $apiKey = isset($_SERVER['HTTP_X_API_KEY']) ? $_SERVER['HTTP_X_API_KEY'] : '';
    
    if (empty($apiKey)) {
        return false;
    }
    
    $validKeys = defined('AI_API_KEYS') ? AI_API_KEYS : [];
    
    if (!is_array($validKeys)) {
        $validKeys = [$validKeys];
    }
    
    return in_array($apiKey, $validKeys);
}

if (!validateApiKey()) {
    http_response_code(401);
    echo json_encode([
        'success' => false,
        'error' => 'unauthorized',
        'message' => '无效的 API Key 或未提供认证信息'
    ]);
    exit;
}

try {
    $db = Database::getInstance();
    
    if (!$db) {
        throw new Exception('数据库连接失败');
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE a.id = :id";
            $article = $db->fetchOne($sql, ['id' => $id]);
        } elseif (isset($_GET['slug'])) {
            $slug = trim($_GET['slug']);
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE a.slug = :slug";
            $article = $db->fetchOne($sql, ['slug' => $slug]);
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'bad_request',
                'message' => '缺少必要参数：id 或 slug'
            ]);
            exit;
        }
        
        if ($article) {
            $categorySql = "SELECT c.* 
                           FROM categories c 
                           INNER JOIN article_categories ac ON c.id = ac.category_id 
                           WHERE ac.article_id = :article_id";
            $categories = $db->fetchAll($categorySql, ['article_id' => $article['id']]);
            
            $article['categories'] = $categories;
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'article' => $article
                ]
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error' => 'not_found',
                'message' => '文章不存在'
            ]);
        }
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'internal_error',
        'message' => '获取文章详情失败：' . $e->getMessage()
    ]);
}
