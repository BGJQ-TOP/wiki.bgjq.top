<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/helpers.php';

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    private function isDatabaseAvailable() {
        return $this->db !== null;
    }

    public function getAll() {
        if (!$this->isDatabaseAvailable()) return [];
        $sql = "SELECT * FROM categories ORDER BY name";
        return $this->db->fetchAll($sql);
    }

    public function getById($id) {
        if (!$this->isDatabaseAvailable()) return null;
        $sql = "SELECT * FROM categories WHERE id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    public function getBySlug($slug) {
        if (!$this->isDatabaseAvailable()) return null;
        $sql = "SELECT * FROM categories WHERE slug = :slug";
        return $this->db->fetchOne($sql, ['slug' => $slug]);
    }

    public function getArticlesByCategory($categoryId, $limit = 20, $offset = 0) {
        if (!$this->isDatabaseAvailable()) return [];
        $sql = "SELECT a.*, u.username as author_name 
                FROM articles a 
                INNER JOIN article_categories ac ON a.id = ac.article_id 
                LEFT JOIN users u ON a.author_id = u.id 
                WHERE ac.category_id = :category_id 
                ORDER BY a.updated_at DESC 
                LIMIT :limit OFFSET :offset";
        return $this->db->fetchAll($sql, ['category_id' => $categoryId, 'limit' => $limit, 'offset' => $offset]);
    }

    public function getArticleCategories($articleId) {
        if (!$this->isDatabaseAvailable()) return [];
        $sql = "SELECT c.* FROM categories c 
                INNER JOIN article_categories ac ON c.id = ac.category_id 
                WHERE ac.article_id = :article_id";
        return $this->db->fetchAll($sql, ['article_id' => $articleId]);
    }

    public function getAllWithArticles() {
        if (!$this->isDatabaseAvailable()) return [];
        $sql = "SELECT c.*, a.id as article_id, a.title as article_title, a.slug as article_slug 
                FROM categories c 
                LEFT JOIN article_categories ac ON c.id = ac.category_id 
                LEFT JOIN articles a ON ac.article_id = a.id 
                ORDER BY c.name, a.title";
        $results = $this->db->fetchAll($sql);
        
        $categories = [];
        foreach ($results as $row) {
            $catId = $row['id'];
            if (!isset($categories[$catId])) {
                $categories[$catId] = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'slug' => $row['slug'],
                    'articles' => []
                ];
            }
            if ($row['article_id']) {
                $categories[$catId]['articles'][] = [
                    'id' => $row['article_id'],
                    'title' => $row['article_title'],
                    'slug' => $row['article_slug']
                ];
            }
        }
        return array_values($categories);
    }

    public function addArticleToCategory($articleId, $categoryId) {
        $sql = "INSERT IGNORE INTO article_categories (article_id, category_id) VALUES (:article_id, :category_id)";
        $this->db->query($sql, ['article_id' => $articleId, 'category_id' => $categoryId]);
    }

    public function removeArticleFromCategory($articleId, $categoryId) {
        $sql = "DELETE FROM article_categories WHERE article_id = :article_id AND category_id = :category_id";
        $this->db->query($sql, ['article_id' => $articleId, 'category_id' => $categoryId]);
    }
}
