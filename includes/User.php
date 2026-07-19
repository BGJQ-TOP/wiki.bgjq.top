<?php
require_once __DIR__ . '/Database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function register($username, $password, $email, $inviteCode) {
        $invite = $this->db->fetchOne(
            "SELECT * FROM invite_codes WHERE code = :code AND is_used = FALSE",
            ['code' => $inviteCode]
        );

        if (!$invite) {
            return ['success' => false, 'message' => '邀请码无效或已使用'];
        }

        $existingUser = $this->db->fetchOne(
            "SELECT id FROM users WHERE username = :username",
            ['username' => $username]
        );

        if ($existingUser) {
            return ['success' => false, 'message' => '用户名已存在'];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $userId = $this->db->insert('users', [
            'username' => $username,
            'password_hash' => $passwordHash,
            'email' => $email
        ]);

        $this->db->update(
            'invite_codes',
            [
                'is_used' => true,
                'used_by' => $userId,
                'used_at' => date('Y-m-d H:i:s')
            ],
            'id = :id',
            ['id' => $invite['id']]
        );

        return ['success' => true, 'user_id' => $userId];
    }

    public function login($username, $password) {
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE username = :username",
            ['username' => $username]
        );

        if (!$user) {
            return ['success' => false, 'message' => '用户名或密码错误'];
        }

        if (!password_verify($password, $user['password_hash'])) {
            return ['success' => false, 'message' => '用户名或密码错误'];
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_admin'] = $user['is_admin'];

        return ['success' => true, 'user' => $user];
    }

    public function logout() {
        session_unset();
        session_destroy();
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function isAdmin() {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
    }

    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        return $this->db->fetchOne(
            "SELECT id, username, email, created_at, is_admin FROM users WHERE id = :id",
            ['id' => $_SESSION['user_id']]
        );
    }

    public function getById($id) {
        return $this->db->fetchOne(
            "SELECT id, username, email, created_at, is_admin FROM users WHERE id = :id",
            ['id' => $id]
        );
    }

    public function generateInviteCode($createdBy) {
        $code = strtoupper(bin2hex(random_bytes(8)));
        
        $this->db->insert('invite_codes', [
            'code' => $code,
            'created_by' => $createdBy
        ]);

        return $code;
    }

    public function getInviteCodes($createdBy = null) {
        if ($createdBy) {
            return $this->db->fetchAll(
                "SELECT ic.*, u.username as creator_name, u2.username as used_by_name 
                 FROM invite_codes ic 
                 LEFT JOIN users u ON ic.created_by = u.id 
                 LEFT JOIN users u2 ON ic.used_by = u2.id 
                 WHERE ic.created_by = :created_by 
                 ORDER BY ic.created_at DESC",
                ['created_by' => $createdBy]
            );
        }
        return $this->db->fetchAll(
            "SELECT ic.*, u.username as creator_name, u2.username as used_by_name 
             FROM invite_codes ic 
             LEFT JOIN users u ON ic.created_by = u.id 
             LEFT JOIN users u2 ON ic.used_by = u2.id 
             ORDER BY ic.created_at DESC"
        );
    }

    public function canEditArticle($articleId, $userId = null) {
        if (!$userId) {
            if (!$this->isLoggedIn()) {
                return false;
            }
            $userId = $_SESSION['user_id'];
        }

        if ($this->isAdmin()) {
            return true;
        }

        $permission = $this->db->fetchOne(
            "SELECT * FROM article_permissions WHERE article_id = :article_id AND user_id = :user_id AND can_edit = TRUE",
            ['article_id' => $articleId, 'user_id' => $userId]
        );

        return !!$permission;
    }

    public function grantEditPermission($articleId, $userId) {
        try {
            $this->db->insert('article_permissions', [
                'article_id' => $articleId,
                'user_id' => $userId,
                'can_edit' => true
            ]);
            return true;
        } catch (Exception $e) {
            error_log('Error granting permission: ' . $e->getMessage());
            return false;
        }
    }

    public function revokeEditPermission($articleId, $userId) {
        try {
            $result = $this->db->delete(
                'article_permissions',
                'article_id = :article_id AND user_id = :user_id',
                ['article_id' => $articleId, 'user_id' => $userId]
            );
            return $result > 0;
        } catch (Exception $e) {
            error_log('Error revoking permission: ' . $e->getMessage());
            return false;
        }
    }

    public function getUsersWithPermission($articleId) {
        return $this->db->fetchAll(
            "SELECT u.* FROM users u 
             JOIN article_permissions ap ON u.id = ap.user_id 
             WHERE ap.article_id = :article_id AND ap.can_edit = TRUE",
            ['article_id' => $articleId]
        );
    }

    public function getUserPermissions($userId) {
        return $this->db->fetchAll(
            "SELECT a.* FROM articles a 
             JOIN article_permissions ap ON a.id = ap.article_id 
             WHERE ap.user_id = :user_id AND ap.can_edit = TRUE",
            ['user_id' => $userId]
        );
    }
}
