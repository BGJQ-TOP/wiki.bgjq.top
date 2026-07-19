<?php
/**
 * AI 专用接口 - 搜索文章
 * 为企业微信智能客服助手提供只读数据访问
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../../includes/config.php';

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
    // 直接创建 PDO 连接
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        
        // 确保参数有效
        if ($limit <= 0) $limit = 10;
        if ($limit > 50) $limit = 50;
        
        if (empty($query)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error' => 'bad_request',
                'message' => '缺少搜索关键词参数 q'
            ]);
            exit;
        }
        
        $searchQuery = '%' . $query . '%';
        $sql = "SELECT a.*, u.username as author_name 
                FROM articles a 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE a.title LIKE :search 
                   OR a.summary LIKE :search2 
                   OR a.content LIKE :search3
                ORDER BY a.views DESC 
                LIMIT :limit";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':search', $searchQuery, PDO::PARAM_STR);
        $stmt->bindValue(':search2', $searchQuery, PDO::PARAM_STR);
        $stmt->bindValue(':search3', $searchQuery, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        
        $articles = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'data' => [
                'query' => $query,
                'articles' => $articles,
                'total' => count($articles)
            ]
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'internal_error',
        'message' => '搜索失败：' . $e->getMessage()
    ]);
}
