-- ============================================================
-- 邦国崛起百科 (wiki.bgjq.top) 数据库初始化脚本
-- ============================================================
-- 使用方法：
--   1. 以 MySQL root 用户登录：mysql -u root -p
--   2. 执行脚本：source /path/to/init_database.sql
--   或：mysql -u root -p < init_database.sql
--
-- 安全提示：
--   运行前请务必修改下方的数据库密码（替换 CHANGE_ME_PASSWORD）
--   运行后请删除此文件或妥善保管，不要提交到公开仓库
-- ============================================================

-- ============================================================
-- 第一步：创建数据库用户（以 root 身份执行）
-- ============================================================

-- 创建用户（如果已存在则跳过）
-- 注意：请将 'CHANGE_ME_PASSWORD' 替换为强密码
CREATE USER IF NOT EXISTS 'bgjq'@'localhost' IDENTIFIED BY 'CHANGE_ME_PASSWORD';

-- ============================================================
-- 第二步：创建数据库
-- ============================================================

CREATE DATABASE IF NOT EXISTS wiki
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- ============================================================
-- 第三步：授予权限
-- ============================================================

GRANT ALL PRIVILEGES ON wiki.* TO 'bgjq'@'localhost';
FLUSH PRIVILEGES;

-- ============================================================
-- 第四步：选择数据库并创建表结构
-- ============================================================

USE wiki;

-- 用户表
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin BOOLEAN DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 邀请码表
CREATE TABLE IF NOT EXISTS invite_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(100) NOT NULL UNIQUE,
    created_by INT NOT NULL,
    used_by INT,
    is_used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    used_at TIMESTAMP NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (used_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章表
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL UNIQUE,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    summary LONGTEXT,
    author_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    views INT DEFAULT 0,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章版本历史表
CREATE TABLE IF NOT EXISTS article_revisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    summary LONGTEXT,
    editor_id INT,
    edit_summary VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (editor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 分类表
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    parent_id INT,
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章分类关联表
CREATE TABLE IF NOT EXISTS article_categories (
    article_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (article_id, category_id),
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 文章权限表
CREATE TABLE IF NOT EXISTS article_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    user_id INT NOT NULL,
    can_edit BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_article_user (article_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 第五步：插入初始数据
-- ============================================================

-- 管理员账户
-- 重要：请使用 PHP 生成密码哈希后替换下方占位符
-- 生成方法：php -r "echo password_hash('your_password', PASSWORD_BCRYPT);"
INSERT IGNORE INTO users (username, password_hash, email, is_admin) VALUES
('admin', '$2y$10$CHANGE_ME_RUN_php_hash_generator', 'admin@example.com', TRUE);

-- 分类数据
INSERT IGNORE INTO categories (name, slug, description) VALUES
('邦国崛起', 'bangguo-jueqi', '关于邦国崛起服务器的相关内容'),
('玩家指南', 'wanjia-zhinan', '玩家入门和进阶指南'),
('玩法教程', 'wanfa-jiaocheng', '详细的玩法教程'),
('服务器信息', 'fuwuqi-xinxi', '服务器相关信息'),
('规则', 'guize', '服务器规则和规范'),
('活动', 'huodong', '服务器活动信息');

-- 初始文章（从 database.sql 导入，或通过 wiki 管理后台创建）
-- 如果此前有 database.sql 备份，可单独执行文章部分的数据导入

-- ============================================================
-- 完成
-- ============================================================
-- 验证安装：
--   mysql -u bgjq -p -e "USE wiki; SHOW TABLES;"
--   mysql -u bgjq -p -e "USE wiki; SELECT COUNT(*) FROM articles;"