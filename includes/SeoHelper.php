<?php
/**
 * SEO 辅助类
 * 用于自动生成和优化 SEO 相关的标题、描述等信息
 */
class SeoHelper
{
    /**
     * 优化标题长度
     * SEO 最佳实践：标题长度应在 50-60 个字符之间
     * 
     * @param string $title 原始标题
     * @param string $siteName 网站名称
     * @return string 优化后的标题
     */
    public static function optimizeTitle($title, $siteName = SITE_NAME)
    {
        $minLength = 30;
        $maxLength = 60;
        $currentLength = mb_strlen($title);
        
        // 如果标题长度合适，直接返回
        if ($currentLength >= $minLength && $currentLength <= $maxLength) {
            return $title;
        }
        
        // 如果标题太短，添加补充信息
        if ($currentLength < $minLength) {
            // 补充描述模板
            $supplements = [
                ' - 深入了解相关知识和详细信息',
                ' - 完整指南和详细说明',
                ' - 专业百科知识解读',
                ' - 详细教程和实用指南',
                ' - 全面解析与深度介绍',
            ];
            
            $result = $title;
            foreach ($supplements as $supplement) {
                $testTitle = $result . $supplement;
                if (mb_strlen($testTitle) >= $minLength && mb_strlen($testTitle) <= $maxLength) {
                    return $testTitle;
                }
            }
            
            // 如果还是不够，添加网站名称
            if ($siteName && mb_strlen($title . ' - ' . $siteName) <= $maxLength) {
                return $title . ' - ' . $siteName;
            }
            
            return $result;
        }
        
        // 如果标题太长，截断并添加省略号
        if ($currentLength > $maxLength) {
            return mb_substr($title, 0, $maxLength - 3) . '...';
        }
        
        return $title;
    }
    
    /**
     * 优化描述长度
     * SEO 最佳实践：描述长度应在 150-160 个字符之间
     * 
     * @param string $description 原始描述
     * @param string $title 文章标题
     * @param string $content 文章内容（可选）
     * @return string 优化后的描述
     */
    public static function optimizeDescription($description, $title = '', $content = '')
    {
        $minLength = 80;
        $targetMinLength = 150;
        $targetMaxLength = 160;
        $maxLength = 200;
        
        $currentLength = mb_strlen($description);
        
        // 如果描述长度合适，直接返回
        if ($currentLength >= $targetMinLength && $currentLength <= $targetMaxLength) {
            return $description;
        }
        
        // 如果描述太短，需要扩充
        if ($currentLength < $targetMinLength) {
            // 标准描述模板
            $templates = [
                '本文详细介绍{title}相关内容，包括完整的知识体系、实用技巧和深度解析。邦国崛起百科专注于提供高质量的百科知识，涵盖我的世界、邦国崛起、MC 国战服等丰富内容，是您获取知识的理想平台。',
                '探索{title}的完整指南，深入了解相关概念、实践方法和应用技巧。作为专业的百科全书平台，我们致力于为用户提供全面、准确、实用的知识内容，助力您的学习与成长。',
                '深入了解{title}，获取专业、系统的知识解读。邦国崛起百科汇集丰富的知识资源，包括详细教程、实用指南和深度分析，帮助您全面掌握相关知识，提升认知水平。',
                '{title}详细介绍：本文提供全面的知识讲解、实用的操作指南和深度的内容分析。邦国崛起百科作为开放的知识平台，持续为用户提供高质量的百科内容和专业的知识服务。',
                '关于{title}的完整介绍，包含详细的知识点、实用的技巧和深入的分析。欢迎访问邦国崛起百科，探索更多精彩内容，获取专业的知识解读和实用的学习资源。',
            ];
            
            // 尝试使用模板替换
            foreach ($templates as $template) {
                $filledTemplate = str_replace('{title}', $title ?: '相关内容', $template);
                $length = mb_strlen($filledTemplate);
                if ($length >= $targetMinLength && $length <= $targetMaxLength) {
                    return $filledTemplate;
                }
            }
            
            // 如果原描述不为空，可以拼接
            if (!empty($description) && $currentLength > 0) {
                $defaultSuffix = '。邦国崛起百科是专注于我的世界、邦国崛起、MC 国战服等内容的自由开放百科全书平台，提供丰富、专业、实用的知识内容，欢迎探索更多精彩内容。';
                $combined = $description . $defaultSuffix;
                
                if (mb_strlen($combined) > $targetMaxLength) {
                    $combined = mb_substr($combined, 0, $targetMaxLength - 3) . '...';
                }
                
                return $combined;
            }
            
            // 使用默认描述
            return '邦国崛起百科专注于提供我的世界、邦国崛起、MC 国战服等内容的完整知识体系，包括详细教程、实用指南和深度解析，是您获取知识、学习技能的理想平台。';
        }
        
        // 如果描述太长，截断
        if ($currentLength > $maxLength) {
            // 找到最后一个句号
            $truncated = mb_substr($description, 0, $targetMaxLength);
            $lastPeriod = mb_strrpos($truncated, '。');
            
            if ($lastPeriod > $targetMinLength) {
                return mb_substr($truncated, 0, $lastPeriod + 1);
            }
            
            return mb_substr($description, 0, $targetMaxLength - 3) . '...';
        }
        
        return $description;
    }
    
    /**
     * 为文章生成 SEO 友好的标题（动态渲染时使用）
     * 
     * @param array $article 文章数据
     * @return string 优化后的标题
     */
    public static function generateArticleTitle($article)
    {
        $title = $article['title'] ?? '';
        return self::optimizeTitle($title);
    }
    
    /**
     * 为文章生成 SEO 友好的描述（动态渲染时使用）
     * 
     * @param array $article 文章数据
     * @return string 优化后的描述
     */
    public static function generateArticleDescription($article)
    {
        $title = $article['title'] ?? '';
        $summary = $article['summary'] ?? '';
        $content = $article['content'] ?? '';
        
        // 如果有摘要，优先使用摘要
        if (!empty($summary)) {
            return self::optimizeDescription($summary, $title, $content);
        }
        
        // 如果没有摘要，从内容中提取
        if (!empty($content)) {
            // 移除 HTML 标签
            $textContent = strip_tags($content);
            // 取前 200 个字符
            $extract = mb_substr($textContent, 0, 200);
            return self::optimizeDescription($extract, $title, $content);
        }
        
        // 默认描述
        return self::optimizeDescription('', $title, '');
    }
    
    /**
     * 动态优化页面标题（用于页面渲染时）
     * 不修改数据库，只在输出时优化
     * 
     * @param string $title 原始标题
     * @param string $siteName 网站名称
     * @return string 优化后的标题
     */
    public static function renderTitle($title, $siteName = SITE_NAME)
    {
        return self::optimizeTitle($title, $siteName);
    }
    
    /**
     * 动态优化页面描述（用于页面渲染时）
     * 不修改数据库，只在输出时优化
     * 
     * @param string $description 原始描述
     * @param string $title 文章标题
     * @param string $content 文章内容
     * @return string 优化后的描述
     */
    public static function renderDescription($description, $title = '', $content = '')
    {
        return self::optimizeDescription($description, $title, $content);
    }
    
    /**
     * 生成关键词标签
     * 
     * @param string $title 标题
     * @param array $categories 分类列表
     * @return string 关键词字符串
     */
    public static function generateKeywords($title, $categories = [])
    {
        $baseKeywords = ['邦国崛起', '百科', '我的世界', 'MC 国战服', '我的世界服务器'];
        
        // 添加标题作为关键词
        $keywords = array_merge($baseKeywords, [$title]);
        
        // 添加分类作为关键词
        foreach ($categories as $category) {
            if (isset($category['name'])) {
                $keywords[] = $category['name'];
            }
        }
        
        // 去重并限制数量
        $keywords = array_unique($keywords);
        $keywords = array_slice($keywords, 0, 15);
        
        return implode(', ', $keywords);
    }
    
    /**
     * 检查并报告 SEO 问题
     * 
     * @param array $article 文章数据
     * @return array SEO 问题报告
     */
    public static function checkSeoIssues($article)
    {
        $issues = [];
        
        // 检查标题长度
        $titleLength = mb_strlen($article['title'] ?? '');
        if ($titleLength < 30) {
            $issues[] = [
                'type' => 'warning',
                'field' => 'title',
                'message' => sprintf('标题过短（%d 字符），建议至少 30 个字符', $titleLength),
                'current' => $article['title'],
                'suggested' => self::optimizeTitle($article['title'])
            ];
        } elseif ($titleLength > 60) {
            $issues[] = [
                'type' => 'warning',
                'field' => 'title',
                'message' => sprintf('标题过长（%d 字符），建议不超过 60 个字符', $titleLength),
                'current' => $article['title'],
                'suggested' => self::optimizeTitle($article['title'])
            ];
        }
        
        // 检查描述长度
        $descLength = mb_strlen($article['summary'] ?? '');
        if ($descLength < 80) {
            $issues[] = [
                'type' => 'warning',
                'field' => 'description',
                'message' => sprintf('描述过短（%d 字符），建议至少 80 个字符', $descLength),
                'current' => $article['summary'] ?? '',
                'suggested' => self::generateArticleDescription($article)
            ];
        } elseif ($descLength > 200) {
            $issues[] = [
                'type' => 'warning',
                'field' => 'description',
                'message' => sprintf('描述过长（%d 字符），建议不超过 200 个字符', $descLength),
                'current' => $article['summary'],
                'suggested' => self::optimizeDescription($article['summary'], $article['title'])
            ];
        }
        
        return $issues;
    }
    
    /**
     * 批量优化所有文章的 SEO 数据
     * 
     * @return array 优化结果
     */
    public static function batchOptimizeAllArticles()
    {
        require_once __DIR__ . '/Article.php';
        $articleModel = new Article();
        
        // 获取所有文章
        $articles = $articleModel->getAll(1000);
        
        $results = [
            'total' => count($articles),
            'optimized' => 0,
            'issues' => []
        ];
        
        foreach ($articles as $article) {
            $issues = self::checkSeoIssues($article);
            
            if (!empty($issues)) {
                $results['issues'][] = [
                    'id' => $article['id'],
                    'title' => $article['title'],
                    'slug' => $article['slug'],
                    'issues' => $issues
                ];
            }
            
            $results['optimized'] += count($issues);
        }
        
        return $results;
    }
}
