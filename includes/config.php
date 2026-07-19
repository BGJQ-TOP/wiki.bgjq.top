<?php
if (!defined('CONFIG_INCLUDED')) {
    define('CONFIG_INCLUDED', true);
    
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
    // 格式：单个 key 字符串，或多个 key 的数组
    // 示例：define('AI_API_KEYS', 'your-secret-api-key-here');
    // 示例：define('AI_API_KEYS', ['key1', 'key2']);
    if (!defined('AI_API_KEYS')) {
        define('AI_API_KEYS', ['your-ai-api-key-1', 'your-ai-api-key-2', 'your-ai-api-key-3']);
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
