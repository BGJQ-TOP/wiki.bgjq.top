<?php
require_once __DIR__ . '/../includes/Category.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: https://wiki.bgjq.top');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$categoryModel = new Category();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'OPTIONS':
            echo json_encode(['success' => true]);
            break;
            
        case 'GET':
            if (isset($_GET['id'])) {
                $id = (int)$_GET['id'];
                $category = $categoryModel->getById($id);
                if ($category) {
                    $articles = $categoryModel->getArticlesByCategory($id);
                    echo json_encode(['success' => true, 'data' => ['category' => $category, 'articles' => $articles]]);
                } else {
                    echo json_encode(['success' => false, 'message' => '分类不存在']);
                }
            } elseif (isset($_GET['slug'])) {
                $slug = trim($_GET['slug']);
                $category = $categoryModel->getBySlug($slug);
                if ($category) {
                    $articles = $categoryModel->getArticlesByCategory($category['id']);
                    echo json_encode(['success' => true, 'data' => ['category' => $category, 'articles' => $articles]]);
                } else {
                    echo json_encode(['success' => false, 'message' => '分类不存在']);
                }
            } elseif (isset($_GET['article_id'])) {
                $articleId = (int)$_GET['article_id'];
                $categories = $categoryModel->getArticleCategories($articleId);
                echo json_encode(['success' => true, 'data' => $categories]);
            } else {
                $categories = $categoryModel->getAll();
                echo json_encode(['success' => true, 'data' => $categories]);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => '不支持的请求方法']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => '服务器内部错误: ' . $e->getMessage()]);
}
