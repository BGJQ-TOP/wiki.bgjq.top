<?php
require_once __DIR__ . '/config.php';

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }

    public static function getInstance() {
        try {
            if (self::$instance === null) {
                self::$instance = new self();
            }
            return self::$instance;
        } catch (Exception $e) {
            error_log("Error getting database instance: " . $e->getMessage());
            // Return null instead of throwing to avoid 500 error
            return null;
        }
    }

    public function getConnection() {
        return $this->pdo;
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (Exception $e) {
            error_log("Error executing query: " . $e->getMessage() . " SQL: " . $sql);
            throw $e;
        }
    }

    public function fetchAll($sql, $params = []) {
        try {
            // 创建参数的副本，避免修改原始参数
            $processedParams = [];
            // 处理特定参数，确保它们是整数
            $integerParams = ['limit', 'offset', 'id', 'article_id', 'revision_id'];
            foreach ($params as $key => $value) {
                if (in_array($key, $integerParams)) {
                    $processedParams[$key] = (int)$value;
                }
                // 确保其他参数是字符串类型
                else {
                    $processedParams[$key] = (string)$value;
                }
            }
            $stmt = $this->query($sql, $processedParams);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Error fetching all: " . $e->getMessage());
            return [];
        }
    }

    public function fetchOne($sql, $params = []) {
        try {
            // 创建参数的副本，避免修改原始参数
            $processedParams = [];
            // 处理参数，确保它们是正确的类型
            foreach ($params as $key => $value) {
                if (in_array($key, ['id', 'article_id', 'revision_id'])) {
                    $processedParams[$key] = (int)$value;
                } else {
                    // 确保字符串参数是字符串类型
                    $processedParams[$key] = (string)$value;
                }
            }
            $stmt = $this->query($sql, $processedParams);
            $result = $stmt->fetch();
            return $result === false ? null : $result;
        } catch (Exception $e) {
            error_log("Error fetching one: " . $e->getMessage());
            return null;
        }
    }

    public function insert($table, $data) {
        try {
            $columns = implode(', ', array_keys($data));
            $placeholders = ':' . implode(', :', array_keys($data));
            $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
            $this->query($sql, $data);
            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            error_log("Error inserting: " . $e->getMessage());
            throw $e;
        }
    }

    public function update($table, $data, $where, $whereParams = []) {
        try {
            $set = [];
            foreach (array_keys($data) as $column) {
                $set[] = "$column = :$column";
            }
            $setClause = implode(', ', $set);
            $sql = "UPDATE $table SET $setClause WHERE $where";
            $params = array_merge($data, $whereParams);
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Error updating: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($table, $where, $params = []) {
        try {
            $sql = "DELETE FROM $table WHERE $where";
            $stmt = $this->query($sql, $params);
            return $stmt->rowCount();
        } catch (Exception $e) {
            error_log("Error deleting: " . $e->getMessage());
            throw $e;
        }
    }
}
