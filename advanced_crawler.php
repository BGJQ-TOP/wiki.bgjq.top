<?php
/**
 * 高级语雀爬虫
 */

class AdvancedYuqueCrawler {
    private $baseUrl = 'https://bgjq.yuque.com';
    private $visited = [];
    private $foundLinks = [];
    
    public function __construct() {
        libxml_use_internal_errors(true);
    }
    
    public function fetchPage($url) {
        echo "正在获取: $url\n";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: zh-CN,zh;q=0.9,en;q=0.8',
            'Cache-Control: no-cache',
            'Pragma: no-cache'
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode != 200) {
            echo "HTTP错误: $httpCode\n";
            return null;
        }
        
        return $html;
    }
    
    public function extractLinks($html, $baseUrl) {
        $links = [];
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);
        
        $anchorNodes = $xpath->query('//a[@href]');
        foreach ($anchorNodes as $node) {
            $href = $node->getAttribute('href');
            $text = trim($node->nodeValue);
            
            if (empty($href) || empty($text)) continue;
            
            $absoluteUrl = $this->resolveUrl($href, $baseUrl);
            
            if ($this->isRelevantUrl($absoluteUrl)) {
                $links[$absoluteUrl] = $text;
            }
        }
        
        return $links;
    }
    
    private function resolveUrl($url, $base) {
        if (parse_url($url, PHP_URL_SCHEME) != '') {
            return $url;
        }
        
        if (strpos($url, '//') === 0) {
            return 'https:' . $url;
        }
        
        if (strpos($url, '/') === 0) {
            return parse_url($base, PHP_URL_SCHEME) . '://' . parse_url($base, PHP_URL_HOST) . $url;
        }
        
        return $base . '/' . $url;
    }
    
    private function isRelevantUrl($url) {
        if (strpos($url, 'bgjq.yuque.com') === false) return false;
        if (in_array($url, $this->visited)) return false;
        
        $exclude = ['login', 'signup', 'logout', 'settings', 'api', 'assets', 'static'];
        foreach ($exclude as $e) {
            if (strpos($url, $e) !== false) return false;
        }
        
        return true;
    }
    
    public function extractContent($html) {
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        $xpath = new DOMXPath($dom);
        
        $title = '';
        $titleNodes = $xpath->query('//title');
        if ($titleNodes->length > 0) {
            $title = trim($titleNodes->item(0)->nodeValue);
        }
        
        $content = '';
        
        $contentSelectors = [
            '//div[contains(@class, "doc-content")]',
            '//article',
            '//div[contains(@class, "content")]',
            '//main'
        ];
        
        foreach ($contentSelectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                $content = $dom->saveHTML($nodes->item(0));
                break;
            }
        }
        
        return [
            'title' => $title,
            'content' => $content ?: $html
        ];
    }
    
    public function crawl($startUrl, $maxDepth = 2) {
        $queue = [[$startUrl, 0]];
        $results = [];
        
        while (!empty($queue)) {
            list($url, $depth) = array_shift($queue);
            
            if (in_array($url, $this->visited) || $depth > $maxDepth) continue;
            $this->visited[] = $url;
            
            echo "深度 $depth: 处理 $url\n";
            
            $html = $this->fetchPage($url);
            if (!$html) continue;
            
            $pageData = $this->extractContent($html);
            $results[$url] = $pageData;
            
            if ($depth < $maxDepth) {
                $links = $this->extractLinks($html, $url);
                foreach ($links as $linkUrl => $linkText) {
                    if (!in_array($linkUrl, $this->visited)) {
                        $queue[] = [$linkUrl, $depth + 1];
                        $this->foundLinks[$linkUrl] = $linkText;
                    }
                }
            }
            
            sleep(1);
        }
        
        return $results;
    }
}

echo "=== 邦国崛起语雀爬虫 ===\n\n";

$crawler = new AdvancedYuqueCrawler();
$startUrl = 'https://bgjq.yuque.com/org-wiki-bgjq-kc4g7v/guide';

echo "开始爬取...\n\n";
$results = $crawler->crawl($startUrl, 1);

echo "\n=== 爬取结果 ===\n";
echo "共访问 " . count($results) . " 个页面\n";
echo "发现 " . count($crawler->foundLinks) . " 个链接\n\n";

if (!empty($crawler->foundLinks)) {
    echo "发现的链接:\n";
    foreach ($crawler->foundLinks as $url => $text) {
        echo "  - $text: $url\n";
    }
}

echo "\n保存原始数据...\n";
file_put_contents(__DIR__ . '/crawled_data.json', json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "完成！数据已保存到 crawled_data.json\n";
