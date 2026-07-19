<?php
/**
 * AI 专用接口 - 文章数据查询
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
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $category = isset($_GET['category']) ? trim($_GET['category']) : '';
        
        // 确保参数有效
        if ($limit <= 0) $limit = 20;
        if ($offset < 0) $offset = 0;
        if ($limit > 100) $limit = 100;
        
        if (!empty($category)) {
            $safeLimit = (int)$limit;
            $safeOffset = (int)$offset;
            
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    LEFT JOIN article_categories ac ON a.id = ac.article_id 
                    LEFT JOIN categories c ON ac.category_id = c.id 
                    WHERE c.slug = :category 
                    ORDER BY a.created_at DESC 
                    LIMIT $safeLimit OFFSET $safeOffset";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':category', $category, PDO::PARAM_STR);
            $stmt->execute();
            $articles = $stmt->fetchAll();
            
            $countSql = "SELECT COUNT(*) as total 
                        FROM articles a 
                        LEFT JOIN article_categories ac ON a.id = ac.article_id 
                        LEFT JOIN categories c ON ac.category_id = c.id 
                        WHERE c.slug = :category";
            $countStmt = $pdo->prepare($countSql);
            $countStmt->bindValue(':category', $category, PDO::PARAM_STR);
            $countStmt->execute();
            $totalResult = $countStmt->fetch();
            $total = $totalResult ? (int)$totalResult['total'] : 0;
        } else {
            // 直接使用整数拼接，因为 LIMIT/OFFSET 不能绑定参数
            $safeLimit = (int)$limit;
            $safeOffset = (int)$offset;
            
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    ORDER BY a.created_at DESC 
                    LIMIT $safeLimit OFFSET $safeOffset";
            
            $stmt = $pdo->query($sql);
            $articles = $stmt->fetchAll();
            
            $countSql = "SELECT COUNT(*) as total FROM articles";
            $total = (int)$pdo->query($countSql)->fetchColumn();
        }
        
        echo json_encode([
            'success' => true,
            'data' => [
                'articles' => $articles,
                'pagination' => [
                    'total' => $total,
                    'limit' => $limit,
                    'offset' => $offset,
                    'has_more' => $offset + $limit < $total
                ]
            ]
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'internal_error',
        'message' => '获取文章列表失败：' . $e->getMessage()
    ]);
}
