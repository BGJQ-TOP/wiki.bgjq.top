<?php
if (!defined('CONFIG_INCLUDED')) {
    define('CONFIG_INCLUDED', true);
    
    // 加载 .env 文件（如果存在）
    $envFile = __DIR__ . '/../.env';
    if (file_exists($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#') continue;
            $pos = strpos($line, '=');
            if ($pos !== false) {
                $key = trim(substr($line, 0, $pos));
                $value = trim(substr($line, $pos + 1));
                // 去除引号
                if ((($value[0] ?? '') === '"' && substr($value, -1) === '"') ||
                    (($value[0] ?? '') === "'" && substr($value, -1) === "'")) {
                    $value = substr($value, 1, -1);
                }
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
    
    ini_set('memory_limit', '512M');
    ini_set('max_execution_time', 300);
    ini_set('post_max_size', '100M');
    ini_set('upload_max_filesize', '100M');
    ini_set('max_input_vars', 10000);
    ini_set('max_input_nesting_level', 64);
    
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
    define('DB_NAME', getenv('DB_NAME') ?: 'wiki');
    define('DB_USER', getenv('DB_USER') ?: 'bgjq');
    define('DB_PASS', getenv('DB_PASS') ?: 'your-database-password-here');
    
    define('SITE_NAME', '邦国崛起百科');
    define('SITE_URL', 'https://wiki.bgjq.top');
    
    define('CANONICAL_URL', 'https://wiki.bgjq.top');
    
    // AI 专用 API Keys（用于企业微信智能客服）
    // 支持 .env 中用逗号分隔的多个 key，也支持数组形式
    if (!defined('AI_API_KEYS')) {
        $envKeys = getenv('AI_API_KEYS');
        if ($envKeys) {
            define('AI_API_KEYS', array_map('trim', explode(',', $envKeys)));
        } else {
            define('AI_API_KEYS', ['your-ai-api-key-1', 'your-ai-api-key-2', 'your-ai-api-key-3']);
        }
    }
    
    if (session_status() == PHP_SESSION_NONE) {
        session_start([
            'cookie_httponly' => true,
            'cookie_secure' => true,
            'cookie_samesite' => 'Strict',
            'use_strict_mode' => true
        ]);
    }
    
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' https://static.cloudflareinsights.com https://cdn.jsdelivr.net https://www.clarity.ms https://scripts.clarity.ms https://lf1-cdn-tos.bytegoofy.com; connect-src \'self\' https://www.clarity.ms https://scripts.clarity.ms https://j.clarity.ms https://c.clarity.ms https://v.clarity.ms https://lf1-cdn-tos.bytegoofy.com https://zhanzhang.toutiao.com; style-src \'self\' \'unsafe-inline\' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://maxcdn.bootstrapcdn.com; img-src \'self\' data: https://zhanzhang.toutiao.com https://c.clarity.ms; font-src \'self\' data: https://cdnjs.cloudflare.com https://maxcdn.bootstrapcdn.com;');
}
