<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

ini_set('memory_limit', '512M');
ini_set('max_execution_time', 300);
ini_set('post_max_size', '100M');
ini_set('upload_max_filesize', '100M');
ini_set('max_input_vars', 10000);
ini_set('max_input_nesting_level', 64);

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error !== null && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }
        echo json_encode(array(
            'success' => false,
            'message' => 'Server error: ' . $error['message']
        ));
    }
});

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/Article.php';
require_once __DIR__ . '/../includes/User.php';
require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json');

function sendJsonResponse($data) {
    $json = json_encode($data);
    if ($json === false) {
        echo json_encode(array('success' => false, 'message' => 'JSON encoding failed'));
    } else {
        echo $json;
    }
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $userModel = new User();
        if (!$userModel->isLoggedIn()) {
            sendJsonResponse(array('success' => false, 'message' => '用户未登录'));
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            sendJsonResponse(array('success' => false, 'message' => '无效的请求数据'));
        }
        
        $articleModel = new Article();
        $result = $articleModel->create($data, $_SESSION['user_id']);
        
        if ($result) {
            sendJsonResponse(array('success' => true, 'message' => '创建成功'));
        } else {
            sendJsonResponse(array('success' => false, 'message' => '创建失败'));
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $userModel = new User();
        if (!$userModel->isLoggedIn()) {
            sendJsonResponse(array('success' => false, 'message' => '用户未登录'));
        }
        
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (!$id) {
            sendJsonResponse(array('success' => false, 'message' => '缺少文章ID'));
        }
        
        $data = json_decode(file_get_contents('php://input'), true);
        if (!$data) {
            sendJsonResponse(array('success' => false, 'message' => '无效的请求数据'));
        }
        
        $articleModel = new Article();
        $result = $articleModel->update($id, $data, $_SESSION['user_id'], $data['edit_summary'] ?? '');
        
        if ($result) {
            sendJsonResponse(array('success' => true, 'message' => '保存成功'));
        } else {
            sendJsonResponse(array('success' => false, 'message' => '保存失败，文章不存在'));
        }
    }

    $db = Database::getInstance();
    
    if (!$db) {
        sendJsonResponse(array('success' => false, 'message' => 'Database connection failed'));
    }
    
    if (isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $articleModel = new Article();
        $raw = isset($_GET['raw']) ? true : false;
        $article = $articleModel->getById($id, !$raw);
        
        if ($article) {
            sendJsonResponse(array('success' => true, 'data' => $article));
        } else {
            sendJsonResponse(array('success' => false, 'message' => 'Article not found'));
        }
    }
    
    if (isset($_GET['slug'])) {
        $slug = trim($_GET['slug']);
        $articleModel = new Article();
        $article = $articleModel->getBySlug($slug, true);
        
        if ($article) {
            $db->query("UPDATE articles SET views = views + 1 WHERE id = :id", array('id' => $article['id']));
            sendJsonResponse(array('success' => true, 'data' => $article));
        } else {
            sendJsonResponse(array('success' => false, 'message' => 'Article not found'));
        }
    }
    
    if (isset($_GET['popular'])) {
        $sql = "SELECT a.*, u.username as author_name FROM articles a LEFT JOIN users u ON a.author_id = u.id ORDER BY a.views DESC LIMIT 10";
        $articles = $db->fetchAll($sql, array());
        sendJsonResponse(array('success' => true, 'data' => $articles));
    }
    
    if (isset($_GET['related'])) {
        $articleId = (int)$_GET['related'];
        $articleModel = new Article();
        $relatedArticles = $articleModel->getRelated($articleId, 5);
        sendJsonResponse(array('success' => true, 'data' => $relatedArticles));
    }
    
    if (isset($_GET['search'])) {
        $query = trim($_GET['search']);
        $articleModel = new Article();
        $articles = $articleModel->search($query);
        sendJsonResponse(array('success' => true, 'data' => $articles));
    }
    
    // 版本管理相关API
    if (isset($_GET['action'])) {
        $action = $_GET['action'];
        $articleModel = new Article();
        $userModel = new User();
        
        switch ($action) {
            case 'get_revisions':
                // 获取文章版本历史
                $articleId = isset($_GET['article_id']) ? (int)$_GET['article_id'] : 0;
                if (!$articleId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少文章ID'));
                }
                $revisions = $articleModel->getRevisions($articleId);
                sendJsonResponse(array('success' => true, 'data' => $revisions));
                break;
                
            case 'get_revision':
                // 获取单个版本详情
                $revisionId = isset($_GET['revision_id']) ? (int)$_GET['revision_id'] : 0;
                if (!$revisionId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少版本ID'));
                }
                $revision = $articleModel->getRevision($revisionId);
                if ($revision) {
                    sendJsonResponse(array('success' => true, 'data' => $revision));
                } else {
                    sendJsonResponse(array('success' => false, 'message' => '版本不存在'));
                }
                break;
                
            case 'restore_revision':
                // 恢复到指定版本（需要管理员权限）
                if (!$userModel->isLoggedIn() || !$userModel->isAdmin()) {
                    sendJsonResponse(array('success' => false, 'message' => '权限不足，需要管理员权限'));
                }
                
                $data = json_decode(file_get_contents('php://input'), true);
                $revisionId = isset($data['revision_id']) ? (int)$data['revision_id'] : 0;
                if (!$revisionId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少版本ID'));
                }
                
                $result = $articleModel->restoreRevision($revisionId, $_SESSION['user_id']);
                if ($result['success']) {
                    sendJsonResponse(array('success' => true, 'message' => '回滚成功'));
                } else {
                    sendJsonResponse(array('success' => false, 'message' => $result['message']));
                }
                break;
                
            case 'get_permissions':
                // 获取文章权限列表（需要管理员权限）
                if (!$userModel->isLoggedIn() || !$userModel->isAdmin()) {
                    sendJsonResponse(array('success' => false, 'message' => '权限不足，需要管理员权限'));
                }
                
                $articleId = isset($_GET['article_id']) ? (int)$_GET['article_id'] : 0;
                if (!$articleId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少文章ID'));
                }
                
                $permissions = $userModel->getUsersWithPermission($articleId);
                // 为每个权限添加创建时间
                $db = Database::getInstance();
                $permissionDetails = [];
                foreach ($permissions as $user) {
                    $permission = $db->fetchOne(
                        "SELECT * FROM article_permissions WHERE article_id = :article_id AND user_id = :user_id",
                        ['article_id' => $articleId, 'user_id' => $user['id']]
                    );
                    if ($permission) {
                        $permissionDetails[] = [
                            'user_id' => $user['id'],
                            'username' => $user['username'],
                            'article_id' => $articleId,
                            'created_at' => $permission['created_at']
                        ];
                    }
                }
                sendJsonResponse(array('success' => true, 'data' => $permissionDetails));
                break;
                
            case 'grant_permission':
                // 授予用户编辑权限（需要管理员权限）
                if (!$userModel->isLoggedIn() || !$userModel->isAdmin()) {
                    sendJsonResponse(array('success' => false, 'message' => '权限不足，需要管理员权限'));
                }
                
                $data = json_decode(file_get_contents('php://input'), true);
                $articleId = isset($data['article_id']) ? (int)$data['article_id'] : 0;
                $userId = isset($data['user_id']) ? (int)$data['user_id'] : 0;
                if (!$articleId || !$userId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少文章ID或用户ID'));
                }
                
                $result = $userModel->grantEditPermission($articleId, $userId);
                if ($result) {
                    sendJsonResponse(array('success' => true, 'message' => '权限授予成功'));
                } else {
                    sendJsonResponse(array('success' => false, 'message' => '权限授予失败，可能已存在权限'));
                }
                break;
                
            case 'revoke_permission':
                // 撤销用户编辑权限（需要管理员权限）
                if (!$userModel->isLoggedIn() || !$userModel->isAdmin()) {
                    sendJsonResponse(array('success' => false, 'message' => '权限不足，需要管理员权限'));
                }
                
                $data = json_decode(file_get_contents('php://input'), true);
                $articleId = isset($data['article_id']) ? (int)$data['article_id'] : 0;
                $userId = isset($data['user_id']) ? (int)$data['user_id'] : 0;
                if (!$articleId || !$userId) {
                    sendJsonResponse(array('success' => false, 'message' => '缺少文章ID或用户ID'));
                }
                
                $result = $userModel->revokeEditPermission($articleId, $userId);
                if ($result) {
                    sendJsonResponse(array('success' => true, 'message' => '权限撤销成功'));
                } else {
                    sendJsonResponse(array('success' => false, 'message' => '权限撤销失败，权限不存在'));
                }
                break;
        }
    }
    
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
    $sql = "SELECT a.*, u.username as author_name FROM articles a LEFT JOIN users u ON a.author_id = u.id ORDER BY a.updated_at DESC LIMIT :limit OFFSET :offset";
    $articles = $db->fetchAll($sql, array('limit' => $limit, 'offset' => $offset));
    sendJsonResponse(array('success' => true, 'data' => $articles));
    
} catch (Exception $e) {
    sendJsonResponse(array('success' => false, 'message' => $e->getMessage()));
}
