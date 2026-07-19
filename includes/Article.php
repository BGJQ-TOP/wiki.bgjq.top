<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/Parsedown.php';

class Article {
    private $db;
    private $parsedown;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->parsedown = new Parsedown();
    }
    
    private function isDatabaseAvailable() {
        return $this->db !== null;
    }

    private function parseMarkdown($text) {
        try {
            if ($text === null || $text === '') {
                return '';
            }
            // Ensure text is a string
            $text = (string)$text;
            // Try to parse markdown
            return $this->parsedown->text($text);
        } catch (Exception $e) {
            error_log('Error parsing markdown: ' . $e->getMessage());
            // Return the original text if parsing fails
            return (string)$text;
        }
    }

    public function getAll($limit = 20, $offset = 0) {
        try {
            if (!$this->isDatabaseAvailable()) {
                return [];
            }
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    ORDER BY a.updated_at DESC 
                    LIMIT :limit OFFSET :offset";
            return $this->db->fetchAll($sql, ['limit' => $limit, 'offset' => $offset]);
        } catch (Exception $e) {
            error_log('Error in getAll: ' . $e->getMessage());
            return [];
        }
    }

    public function getBySlug($slug, $parseMarkdown = true) {
        try {
            if (!$this->isDatabaseAvailable()) {
                return null;
            }
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE a.slug = :slug";
            $article = $this->db->fetchOne($sql, ['slug' => $slug]);
            if ($article && $parseMarkdown) {
                $oldLimit = ini_get('memory_limit');
                $oldTimeLimit = ini_get('max_execution_time');
                ini_set('memory_limit', '512M');
                ini_set('max_execution_time', 300);
                try {
                    $article['content_html'] = $this->parseMarkdown($article['content'] ?? '');
                } catch (Error $e) {
                    error_log('Fatal error parsing markdown in getBySlug: ' . $e->getMessage());
                    $article['content_html'] = '<div class="notification is-warning">无法解析文章内容（内存不足或超时）</div>';
                } catch (Exception $e) {
                    error_log('Exception parsing markdown in getBySlug: ' . $e->getMessage());
                    $article['content_html'] = '<div class="notification is-warning">无法解析文章内容</div>';
                } finally {
                    ini_set('memory_limit', $oldLimit);
                    ini_set('max_execution_time', $oldTimeLimit);
                }
            }
            return $article;
        } catch (Exception $e) {
            error_log('Error in getBySlug: ' . $e->getMessage());
            return null;
        }
    }

    public function getById($id, $parseMarkdown = true) {
        try {
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE a.id = :id";
            $article = $this->db->fetchOne($sql, ['id' => $id]);
            if ($article && $parseMarkdown) {
                $oldLimit = ini_get('memory_limit');
                $oldTimeLimit = ini_get('max_execution_time');
                ini_set('memory_limit', '512M');
                ini_set('max_execution_time', 300);
                try {
                    $article['content_html'] = $this->parseMarkdown($article['content'] ?? '');
                } catch (Error $e) {
                    error_log('Fatal error parsing markdown in getById: ' . $e->getMessage());
                    $article['content_html'] = '<div class="notification is-warning">无法解析文章内容（内存不足或超时）</div>';
                } catch (Exception $e) {
                    error_log('Exception parsing markdown in getById: ' . $e->getMessage());
                    $article['content_html'] = '<div class="notification is-warning">无法解析文章内容</div>';
                } finally {
                    ini_set('memory_limit', $oldLimit);
                    ini_set('max_execution_time', $oldTimeLimit);
                }
            }
            return $article;
        } catch (Exception $e) {
            error_log('Error in getById: ' . $e->getMessage());
            return null;
        }
    }

    public function create($data, $authorId) {
        $oldLimit = ini_get('memory_limit');
        $oldTimeLimit = ini_get('max_execution_time');
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        
        try {
            // 检查标题是否已存在，如果存在则添加数字后缀
            $baseTitle = $data['title'];
            $title = $baseTitle;
            $counter = 1;
            
            while (true) {
                $existing = $this->db->fetchOne("SELECT id FROM articles WHERE title = :title", ['title' => $title]);
                if (!$existing) {
                    break;
                }
                $title = $baseTitle . '-' . $counter;
                $counter++;
            }
            
            $data['title'] = $title;
            
            // 生成初始slug
            $baseSlug = slugify($data['title']);
            $slug = $baseSlug;
            $counter = 1;
            
            // 检查slug是否已存在，如果存在则添加数字后缀
            while (true) {
                $existing = $this->getBySlug($slug);
                if (!$existing) {
                    break;
                }
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            
            $data['slug'] = $slug;
            $data['author_id'] = $authorId;
            $articleId = $this->db->insert('articles', $data);
            
            $this->saveRevision($articleId, $data['title'], $data['content'], $data['summary'] ?? '', $authorId, '创建文章');
            
            // 通知搜索引擎新文章
            $articleUrl = SITE_URL . '/pages/view/' . urlencode($data['slug']) . '/';
            indexNow($articleUrl);
            
            // 更新sitemap.xml
            @exec('php ' . __DIR__ . '/../update_sitemap.php');
            
            return $articleId;
        } finally {
            ini_set('memory_limit', $oldLimit);
            ini_set('max_execution_time', $oldTimeLimit);
        }
    }

    public function update($id, $data, $editorId = null, $editSummary = '') {
        $oldLimit = ini_get('memory_limit');
        $oldTimeLimit = ini_get('max_execution_time');
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300);
        
        try {
            $article = $this->getById($id);
            if (!$article) {
                return false;
            }

            $this->saveRevision(
                $id,
                $article['title'],
                $article['content'] ?? '',
                $article['summary'] ?? '',
                $editorId,
                '修改前备份'
            );

            if (isset($data['title']) && $data['title'] !== $article['title']) {
                $data['slug'] = slugify($data['title']);
            }

            // 移除edit_summary字段，因为articles表没有这个列
            unset($data['edit_summary']);

            $this->db->update('articles', $data, 'id = :id', ['id' => $id]);

            $newTitle = $data['title'] ?? $article['title'];
            $newContent = $data['content'] ?? $article['content'] ?? '';
            $newSummary = $data['summary'] ?? $article['summary'] ?? '';
            $this->saveRevision($id, $newTitle, $newContent, $newSummary, $editorId, $editSummary);

            // 通知搜索引擎文章更新
            $newSlug = isset($data['slug']) ? $data['slug'] : $article['slug'];
            $articleUrl = SITE_URL . '/pages/view/' . urlencode($newSlug) . '/';
            indexNow($articleUrl);

            // 更新sitemap.xml
            @exec('php ' . __DIR__ . '/../update_sitemap.php');

            return true;
        } finally {
            ini_set('memory_limit', $oldLimit);
            ini_set('max_execution_time', $oldTimeLimit);
        }
    }

    public function restoreRevision($revisionId, $restorerId = null) {
        $revision = $this->getRevision($revisionId);
        if (!$revision) {
            return ['success' => false, 'message' => '版本不存在'];
        }

        $article = $this->getById($revision['article_id']);
        if (!$article) {
            return ['success' => false, 'message' => '文章不存在'];
        }

        $this->saveRevision(
            $article['id'],
            $article['title'],
            $article['content'] ?? '',
            $article['summary'] ?? '',
            $restorerId,
            '恢复前备份'
        );

        $this->db->update('articles', [
            'title' => $revision['title'],
            'content' => $revision['content'] ?? '',
            'summary' => $revision['summary'] ?? '',
            'slug' => slugify($revision['title'])
        ], 'id = :id', ['id' => $article['id']]);

        $this->saveRevision(
            $article['id'],
            $revision['title'],
            $revision['content'] ?? '',
            $revision['summary'] ?? '',
            $restorerId,
            '恢复到版本 #' . $revisionId
        );

        // 通知搜索引擎文章更新
        $articleUrl = SITE_URL . '/pages/view/' . urlencode(slugify($revision['title'])) . '/';
        indexNow($articleUrl);
        
        // 更新sitemap.xml
        @exec('php ' . __DIR__ . '/../update_sitemap.php');

        return ['success' => true];
    }

    public function delete($id) {
        $result = $this->db->delete('articles', 'id = :id', ['id' => $id]);
        
        // 更新sitemap.xml
        @exec('php ' . __DIR__ . '/../update_sitemap.php');
        
        return $result;
    }

    public function search($query) {
        try {
            error_log('Search query: ' . $query);
            
            if (!$this->isDatabaseAvailable()) {
                error_log('Database not available');
                return [];
            }
            
            if (empty($query)) {
                error_log('Empty search query');
                return [];
            }
            
            // 分割搜索词为多个关键词
            $searchTerms = explode(' ', (string)$query);
            // 移除空字符串
            $searchTerms = array_filter($searchTerms);
            // 如果没有关键词，返回空结果
            if (empty($searchTerms)) {
                error_log('No search terms after splitting');
                return [];
            }
            
            error_log('Search terms: ' . implode(', ', $searchTerms));
            
            $sqlConditions = [];
            $params = [];
            $i = 0;
            
            // 添加模糊匹配的条件，对每个关键词进行匹配
            foreach ($searchTerms as $term) {
                $paramName = "term" . $i;
                $sqlConditions[] = "(a.title LIKE :$paramName OR a.content LIKE :$paramName OR a.summary LIKE :$paramName)";
                $params[$paramName] = "%$term%";
                error_log('Search param: ' . $paramName . ' = ' . "%$term%");
                $i++;
            }
            
            if (empty($sqlConditions)) {
                error_log('No search conditions');
                return [];
            }
            
            $whereClause = implode(' OR ', $sqlConditions);
            error_log('Where clause: ' . $whereClause);
            
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE $whereClause
                    ORDER BY a.updated_at DESC";
            
            error_log('Search SQL: ' . $sql);
            error_log('Search params: ' . print_r($params, true));
            
            $result = $this->db->fetchAll($sql, $params);
            error_log('Search result count: ' . count($result));
            
            return $result;
        } catch (Exception $e) {
            error_log('Error in search: ' . $e->getMessage());
            return [];
        }
    }

    public function getRevisions($articleId) {
        $sql = "SELECT r.*, u.username as editor_name 
                FROM article_revisions r 
                LEFT JOIN users u ON r.editor_id = u.id 
                WHERE r.article_id = :article_id 
                ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, ['article_id' => $articleId]);
    }

    public function getRevision($revisionId) {
        $sql = "SELECT r.*, u.username as editor_name 
                FROM article_revisions r 
                LEFT JOIN users u ON r.editor_id = u.id 
                WHERE r.id = :id";
        return $this->db->fetchOne($sql, ['id' => $revisionId]);
    }

    private function saveRevision($articleId, $title, $content, $summary, $editorId, $editSummary) {
        $this->db->insert('article_revisions', [
            'article_id' => $articleId,
            'title' => $title,
            'content' => $content ?? '',
            'summary' => $summary ?? '',
            'editor_id' => $editorId,
            'edit_summary' => $editSummary
        ]);
    }

    public function incrementViews($id) {
        try {
            if (is_numeric($id) && $this->isDatabaseAvailable()) {
                $this->db->query("UPDATE articles SET views = views + 1 WHERE id = :id", ['id' => (int)$id]);
            }
        } catch (Exception $e) {
            error_log('Error in incrementViews: ' . $e->getMessage());
        }
    }

    public function getPopular($limit = 10) {
        try {
            if (!$this->isDatabaseAvailable()) {
                return [];
            }
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    ORDER BY a.views DESC 
                    LIMIT :limit";
            return $this->db->fetchAll($sql, ['limit' => $limit]);
        } catch (Exception $e) {
            error_log('Error in getPopular: ' . $e->getMessage());
            return [];
        }
    }

    public function getRelated($articleId, $limit = 5) {
        try {
            $sql = "SELECT a.*, u.username as author_name 
                    FROM articles a 
                    LEFT JOIN users u ON a.author_id = u.id 
                    WHERE a.id != :articleId 
                    ORDER BY a.updated_at DESC 
                    LIMIT :limit";
            return $this->db->fetchAll($sql, ['articleId' => $articleId, 'limit' => $limit]);
        } catch (Exception $e) {
            error_log('Error in getRelated: ' . $e->getMessage());
            return [];
        }
    }

    public function checkEditPermission($articleId, $userId) {
        require_once __DIR__ . '/User.php';
        $userModel = new User();
        return $userModel->canEditArticle($articleId, $userId);
    }

    public function getArticlesWithPermission($userId) {
        require_once __DIR__ . '/User.php';
        $userModel = new User();
        return $userModel->getUserPermissions($userId);
    }
}
