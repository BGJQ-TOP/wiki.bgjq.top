<?php
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}

function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'];
}

function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    return trim(htmlspecialchars($data, ENT_QUOTES, 'UTF-8'));
}

function validateInt($value, $min = 0, $max = null) {
    $value = filter_var($value, FILTER_VALIDATE_INT);
    if ($value === false) return false;
    if ($value < $min) return false;
    if ($max !== null && $value > $max) return false;
    return $value;
}

function validateString($value, $minLength = 0, $maxLength = null) {
    if (!is_string($value)) return false;
    $value = trim($value);
    $length = mb_strlen($value, 'UTF-8');
    if ($length < $minLength) return false;
    if ($maxLength !== null && $length > $maxLength) return false;
    return $value;
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function indexNow($url) {
    $apiKey = getenv('INDEXNOW_KEY') ?: '9F8E7D6C5B4A3Z2Y1X0W9V8U7T6S5R4Q3P2O1N';
    if (empty($apiKey)) {
        error_log('[IndexNow] API key not configured');
        return;
    }
    $apiKeyLocation = SITE_URL . '/indexnow_key.txt';
    
    $endpoints = [
        'https://api.bing.com/indexnow',
        'https://api.indexnow.org/indexnow'
    ];
    
    $data = [
        'host' => parse_url(SITE_URL, PHP_URL_HOST),
        'key' => $apiKey,
        'keyLocation' => $apiKeyLocation,
        'urlList' => (array)$url
    ];
    
    foreach ($endpoints as $endpoint) {
        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_exec($ch);
        curl_close($ch);
    }
}

function indexNowBulk($urls) {
    if (count($urls) > 1000) {
        $urlChunks = array_chunk($urls, 1000);
        foreach ($urlChunks as $chunk) {
            indexNow($chunk);
        }
    } else {
        indexNow($urls);
    }
}

define('INDEXNOW_TRIGGER_COUNT', 10);
define('INDEXNOW_CACHE_FILE', __DIR__ . '/../data/indexnow_cache.json');

function autoIndexNow() {
    $cacheFile = INDEXNOW_CACHE_FILE;
    $dataDir = dirname($cacheFile);
    
    if (!is_dir($dataDir)) {
        if (!@mkdir($dataDir, 0755, true)) {
            error_log('[IndexNow] 无法创建 data 目录: ' . $dataDir);
            return false;
        }
    }
    
    $cache = file_exists($cacheFile) ? json_decode(file_get_contents($cacheFile), true) : [
        'count' => 0,
        'last_submit' => 0
    ];
    
    $cache['count'] = isset($cache['count']) ? $cache['count'] + 1 : 1;
    
    $shouldSubmit = false;
    $submitReason = '';
    
    if ($cache['count'] >= INDEXNOW_TRIGGER_COUNT) {
        $shouldSubmit = true;
        $submitReason = '访问次数达到 ' . $cache['count'] . ' 次';
        $cache['count'] = 0;
    }
    
    $oneDay = 86400;
    if (time() - $cache['last_submit'] >= $oneDay) {
        $shouldSubmit = true;
        $submitReason = $submitReason ? $submitReason . ', 超过24小时' : '超过24小时未提交';
        $cache['last_submit'] = time();
    }
    
    file_put_contents($cacheFile, json_encode($cache, JSON_PRETTY_PRINT));
    
    if ($shouldSubmit) {
        $urls = [
            SITE_URL . '/',
            SITE_URL . '/pages/all.php'
        ];
        
        error_log('[IndexNow] 自动提交: ' . $submitReason . ' - URLs: ' . implode(', ', $urls));
        
        indexNow($urls);
        
        return true;
    }
    
    return false;
}
