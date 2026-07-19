<?php

#
#
# Parsedown
# http://parsedown.org
#
# (c) Emanuil Rusev
# http://erusev.com
#
# For the full license information, view the LICENSE file that was distributed
# with this source code.
#
#

class Parsedown
{
    # ~

    const version = '1.8.0-beta-7';

    # ~
    
    protected $DefinitionData = array();

    function text($text)
    {
        # make sure no definitions are set
        $this->DefinitionData = array();

        # standardize line breaks
        $text = str_replace(array("\r\n", "\r"), "\n", $text);

        # remove surrounding line breaks
        $text = trim($text, "\n");

        # if the text contains indentation, we need to handle it
        if (strpos($text, "\t") !== false or strpos($text, '    ') !== false)
        {
            # replace tabs with spaces
            $text = $this->replaceTabs($text);
        }

        # split text into lines
        $lines = explode("\n", $text);

        # iterate through lines to identify blocks
        $markup = $this->lines($lines);

        # trim line breaks
        $markup = trim($markup, "\n");

        return $markup;
    }

    #
    # Lines
    #

    protected function lines(array $lines)
    {
        $CurrentBlock = null;

        foreach ($lines as $line)
        {
            # iterate through blocks and try to identify them

            # ~

            if (chop($line) === '')
            {
                if (isset($CurrentBlock))
                {
                    $CurrentBlock['interrupted'] = true;
                }

                continue;
            }

            # ~

            $indent = 0;

            while (isset($line[$indent]) and $line[$indent] === ' ')
            {
                $indent ++;
            }

            $text = $indent > 0 ? substr($line, $indent) : $line;

            # ~

            $Line = array('indent' => $indent, 'text' => $text, 'body' => $line);

            # ~

            if (isset($CurrentBlock) and ! isset($CurrentBlock['type']) and ! isset($CurrentBlock['interrupted']) and isset($CurrentBlock['name']))
            {
                $continueMethod = 'continue' . $CurrentBlock['name'];
                if (method_exists($this, $continueMethod)) {
                    $continue = $this->{$continueMethod}($Line, $CurrentBlock);

                    if (isset($continue))
                    {
                        $CurrentBlock = $continue;
                        continue;
                    }
                }
            }

            # ~

            if (isset($CurrentBlock['interrupted']))
            {
                $this->addBlock($CurrentBlock);

                unset($CurrentBlock);
            }

            # ~

            $blockTypes = $this->unmarkedBlockTypes;

            foreach ($blockTypes as $blockType)
            {
                $Block = isset($CurrentBlock) ? $this->{'block'.$blockType}($Line, $CurrentBlock) : $this->{'block'.$blockType}($Line);

                if (isset($Block))
                {
                    $CurrentBlock = $Block;

                    continue 2;
                }
            }

            # ~

            if (isset($CurrentBlock))
            {
                $this->addBlock($CurrentBlock);
            }

            # ~

            $blockTypes = $this->markedBlockTypes;

            foreach ($blockTypes as $blockType)
            {
                $Block = $this->{'block'.$blockType}($Line);

                if (isset($Block))
                {
                    $CurrentBlock = $Block;

                    continue 2;
                }
            }

            # ~

            $CurrentBlock = $this->paragraph($Line);
        }

        # ~

        if (isset($CurrentBlock))
        {
            $this->addBlock($CurrentBlock);
        }

        # ~

        return $this->markup($this->BlockStack);
    }

    #
    # Blocks
    #

    # Atx

    protected function blockHeader($Line)
    {
        if (preg_match('/^(#{1,6})[ \t]*(.+?)[ \t]*#+[ \t]*$/', $Line['text'], $matches))
        {
            $Block = array(
                'element' => array(
                    'name' => 'h' . strlen($matches[1]),
                    'handler' => 'line',
                    'text' => $matches[2],
                ),
            );

            return $Block;
        }

        if (preg_match('/^(#{1,6})[ \t]*(.+?)[ \t]*$/', $Line['text'], $matches))
        {
            $Block = array(
                'element' => array(
                    'name' => 'h' . strlen($matches[1]),
                    'handler' => 'line',
                    'text' => $matches[2],
                ),
            );

            return $Block;
        }
    }

    # Setext

    protected function blockSetextHeader($Line, array $Block = null)
    {
        if (! isset($Block) or isset($Block['type']) or isset($Block['interrupted']))
        {
            return;
        }

        if ($Line['indent'] < 4 and $Line['text'][0] === '=' and chop($Line['text'], '=') === '')
        {
            $Block['element']['name'] = 'h1';
            return $Block;
        }

        if ($Line['indent'] < 4 and $Line['text'][0] === '-' and chop($Line['text'], '-') === '')
        {
            $Block['element']['name'] = 'h2';
            return $Block;
        }
    }

    # ~

    # Code

    protected function blockCode($Line, array $Block = null)
    {
        if (isset($Block) and ! isset($Block['type']) and ! isset($Block['interrupted']))
        {
            return;
        }

        if ($Line['indent'] >= 4)
        {
            $text = substr($Line['body'], 4);

            $Block = array(
                'element' => array(
                    'name' => 'pre',
                    'handler' => 'element',
                    'text' => array(
                        'name' => 'code',
                        'text' => $text,
                    ),
                ),
            );

            return $Block;
        }
    }

    protected function continueBlockCode($Line, array $Block)
    {
        if ($Line['indent'] >= 4)
        {
            $text = substr($Line['body'], 4);

            $Block['element']['text']['text'] .= "\n" . $text;

            return $Block;
        }

        if (isset($Block['interrupted']))
        {
            return;
        }
    }

    # ~

    # Fenced Code

    protected function blockFencedCode($Line)
    {
        if (preg_match('/^(['.$Line['text'][0].']{3,})[ ]*([\w-]+)?[ ]*$/', $Line['text'], $matches))
        {
            $Element = array(
                'name' => 'code',
                'text' => '',
            );

            if (isset($matches[2]))
            {
                $Element['attributes'] = array(
                    'class' => 'language-'.$matches[2],
                );
            }

            $Block = array(
                'char' => $Line['text'][0],
                'element' => array(
                    'name' => 'pre',
                    'handler' => 'element',
                    'text' => $Element,
                ),
            );

            return $Block;
        }
    }

    protected function continueBlockFencedCode($Line, array $Block)
    {
        if (isset($Block['closed']))
        {
            return;
        }

        if (preg_match('/^'.$Block['char'].'{3,}[ ]*$/', $Line['text']))
        {
            $Block['closed'] = true;

            return $Block;
        }

        if (isset($Block['element']['text']['text']))
        {
            $Block['element']['text']['text'] .= "\n";
        }

        $Block['element']['text']['text'] .= $Line['body'];

        return $Block;
    }

    # ~

    # Quote

    protected function blockQuote($Line)
    {
        if ($Line['indent'] < 4 and $Line['text'][0] === '>')
        {
            $text = preg_replace('/^>[ \t]?/', '', $Line['text']);

            $Block = array(
                'element' => array(
                    'name' => 'blockquote',
                    'handler' => 'lines',
                    'text' => (array) $text,
                ),
            );

            return $Block;
        }
    }

    protected function continueBlockQuote($Line, array $Block)
    {
        if ($Line['indent'] < 4 and $Line['text'][0] === '>')
        {
            $text = preg_replace('/^>[ \t]?/', '', $Line['text']);

            $Block['element']['text'] []= $text;

            unset($Block['interrupted']);

            return $Block;
        }

        if (isset($Block['interrupted']))
        {
            return;
        }
    }

    # ~

    # List

    protected function blockList($Line)
    {
        list($name, $pattern) = $Line['text'][0] <= '-' ? array('ul', '[*+-]') : array('ol', '[0-9]+[.]');

        if ($Line['indent'] < 4 and preg_match('/^('.$pattern.')[ \t]+(.*)/', $Line['text'], $matches))
        {
            $Block = array(
                'indent' => $Line['indent'],
                'pattern' => $pattern,
                'element' => array(
                    'name' => $name,
                    'handler' => 'elements',
                ),
            );

            $Block['li'] = array(
                'name' => 'li',
                'handler' => 'li',
                'text' => array(
                    $matches[2],
                ),
            );

            $Block['element']['text'] []= & $Block['li'];

            return $Block;
        }
    }

    protected function continueBlockList($Line, array $Block)
    {
        if (isset($Block['interrupted']))
        {
            $Line['text'] = '';
        }

        $listIndent = $Block['indent'] + 4;

        if ($Line['indent'] < $listIndent and preg_match('/^'.$Block['pattern'].'[ \t]+(.*)/', $Line['text'], $matches))
        {
            unset($Block['li']);

            $Block['li'] = array(
                'name' => 'li',
                'handler' => 'li',
                'text' => array(
                    $matches[1],
                ),
            );

            $Block['element']['text'] []= & $Block['li'];

            unset($Block['interrupted']);

            return $Block;
        }

        if (isset($Block['li']))
        {
            if ($Line['indent'] >= $listIndent)
            {
                $text = substr($Line['body'], $listIndent);

                $Block['li']['text'] []= $text;

                return $Block;
            }

            if (isset($Block['interrupted']))
            {
                return;
            }

            if (chop($Line['text']) === '')
            {
                $Block['li']['text'] []= '';

                $Block['interrupted'] = true;

                return $Block;
            }

            $text = $Line['indent'] < $listIndent ? $Line['text'] : substr($Line['body'], $listIndent);

            $Block['li']['text'] []= $text;

            return $Block;
        }
    }

    # ~

    # Table

    protected function blockTable($Line, array $Block = null)
    {
        if (! isset($Block) or isset($Block['type']) or isset($Block['interrupted']))
        {
            return;
        }

        if (isset($Block['element']) and $Block['element']['name'] === 'p')
        {
            $alignments = array();

            # look for an alignment line

            $alignmentsLine = $Line['text'];

            # remove optional leading and trailing pipes

            $alignmentsLine = trim($alignmentsLine);
            $alignmentsLine = trim($alignmentsLine, '|');

            # split into parts

            $parts = explode('|', $alignmentsLine);

            foreach ($parts as $part)
            {
                $part = trim($part);

                if ($part === '')
                {
                    return;
                }

                if ( ! preg_match('/^:?-+:?$/', $part))
                {
                    return;
                }

                if ($part[0] === ':')
                {
                    $alignment = 'left';
                }
                elseif ($part[strlen($part) - 1] === ':')
                {
                    $alignment = 'right';
                }
                else
                {
                    $alignment = null;
                }

                $alignments []= $alignment;
            }

            # ~

            $headerElements = array();

            # remove optional leading and trailing pipes

            $headerLine = $Block['element']['text'];
            $headerLine = trim($headerLine);
            $headerLine = trim($headerLine, '|');

            # split into parts

            $headerParts = explode('|', $headerLine);

            # make sure the number of alignments matches the number of headers

            if (count($alignments) !== count($headerParts))
            {
                return;
            }

            foreach ($headerParts as $index => $headerPart)
            {
                $headerPart = trim($headerPart);

                $Header = array(
                    'name' => 'th',
                    'handler' => 'line',
                    'text' => $headerPart,
                );

                if (isset($alignments[$index]))
                {
                    $alignment = $alignments[$index];

                    $Header['attributes'] = array(
                        'style' => 'text-align: '.$alignment.';',
                    );
                }

                $headerElements []= $Header;
            }

            # ~

            $Block = array(
                'alignments' => $alignments,
                'identified' => true,
                'element' => array(
                    'name' => 'table',
                    'elements' => array(),
                ),
            );

            $Block['element']['elements'] []= array(
                'name' => 'thead',
                'handler' => 'elements',
                'text' => array(
                    array(
                        'name' => 'tr',
                        'handler' => 'elements',
                        'text' => $headerElements,
                    )
                ),
            );

            $Block['element']['elements'] []= array(
                'name' => 'tbody',
                'handler' => 'elements',
                'text' => array(),
            );

            return $Block;
        }
    }

    protected function continueBlockTable($Line, array $Block)
    {
        if (isset($Block['interrupted']))
        {
            return;
        }

        # look for a data line

        $dataLine = $Line['text'];

        # remove optional leading and trailing pipes

        $dataLine = trim($dataLine);
        $dataLine = trim($dataLine, '|');

        # split into parts

        $dataParts = explode('|', $dataLine);

        if (count($dataParts) !== count($Block['alignments']))
        {
            return;
        }

        $dataElements = array();

        foreach ($dataParts as $index => $dataPart)
        {
            $dataPart = trim($dataPart);

            $Data = array(
                'name' => 'td',
                'handler' => 'line',
                'text' => $dataPart,
            );

            if (isset($Block['alignments'][$index]))
            {
                $alignment = $Block['alignments'][$index];

                $Data['attributes'] = array(
                    'style' => 'text-align: '.$alignment.';',
                );
            }

            $dataElements []= $Data;
        }

        $Block['element']['elements'][1]['text'] []= array(
            'name' => 'tr',
            'handler' => 'elements',
            'text' => $dataElements,
        );

        return $Block;
    }

    # ~

    # Reference

    protected function blockReference($Line)
    {
        if ($Line['indent'] < 4 and strpos($Line['text'], ']: ') !== false)
        {
            if (preg_match('/^\[(.+?)\]:[ \t]*<?(\S+?)>?(?:[ \t]+"([^"]+)"|[ \t]+\'([^\']+)\'|[ \t]+\(([^)]+)\))?[ \t]*$/', $Line['text'], $matches))
            {
                $id = strtolower($matches[1]);

                $Data = array(
                    'url' => $matches[2],
                );

                if (isset($matches[3]))
                {
                    $Data['title'] = $matches[3];
                }
                elseif (isset($matches[4]))
                {
                    $Data['title'] = $matches[4];
                }
                elseif (isset($matches[5]))
                {
                    $Data['title'] = $matches[5];
                }

                $this->DefinitionData['Reference'][$id] = $Data;

                $Block = array(
                    'hidden' => true,
                );

                return $Block;
            }
        }
    }

    # ~

    # Paragraph

    protected function paragraph($Line)
    {
        $Block = array(
            'element' => array(
                'name' => 'p',
                'handler' => 'line',
                'text' => $Line['text'],
            ),
        );

        return $Block;
    }

    # ~

    # Markup

    protected function markup(array $Blocks)
    {
        $markup = '';

        foreach ($Blocks as $Block)
        {
            if (isset($Block['hidden']))
            {
                continue;
            }

            $markup .= "\n";
            $markup .= isset($Block['markup']) ? $Block['markup'] : $this->element($Block['element']);
        }

        $markup .= "\n";

        return $markup;
    }

    #
    # Inline Elements
    #

    protected function inline($text)
    {
        $markup = $this->inlineSequence($text);

        return $markup;
    }

    # ~

    protected function inlineSequence($text)
    {
        # this is an inline sequence handler

        $markup = '';

        # $excerpt is based on the first occurrence of a marker

        while ($excerpt = strpbrk($text, $this->inlineMarkerList))
        {
            $marker = $excerpt[0];

            $markerPosition = strpos($text, $marker);

            # 检查标记是否在HTML标签内
            $htmlTagMatch = null;
            if (preg_match('/<[^>]*>/', $text, $htmlTagMatch, PREG_OFFSET_CAPTURE)) {
                $htmlTagStart = $htmlTagMatch[0][1];
                $htmlTagEnd = $htmlTagStart + strlen($htmlTagMatch[0][0]);
                
                # 如果标记在HTML标签内，跳过标签
                if ($markerPosition >= $htmlTagStart && $markerPosition < $htmlTagEnd) {
                    $markup .= substr($text, 0, $htmlTagEnd);
                    $text = substr($text, $htmlTagEnd);
                    continue;
                }
            }

            $Excerpt = array('text' => $excerpt, 'context' => $text);

            foreach ($this->inlineTypes[$marker] as $inlineType)
            {
                $Inline = $this->{'inline'.$inlineType}($Excerpt);

                if (! isset($Inline))
                {
                    continue;
                }

                # makes sure that the inline starts at $markerPosition

                if (isset($Inline['position']) and $Inline['position'] !== $markerPosition)
                {
                    continue;
                }

                # the separator is not part of the element

            $markup .= substr($text, 0, $markerPosition);

            # the parsed text is part of the element

            $markup .= isset($Inline['markup']) ? $Inline['markup'] : $this->element($Inline['element']);

            # 使用markerPosition + Inline['extent']来正确截取文本
            $text = substr($text, $markerPosition + $Inline['extent']);

                continue 2;
            }

            # none of the inline types match, so we consider the marker as text

            $markup .= substr($text, 0, $markerPosition + 1);

            $text = substr($text, $markerPosition + 1);
        }

        $markup .= $text;

        return $markup;
    }

    # ~

    # Emphasis

    protected function inlineEmphasis($Excerpt)
    {
        if (! isset($Excerpt['text'][1]))
        {
            return;
        }

        $marker = $Excerpt['text'][0];

        if ($Excerpt['text'][1] === $marker and preg_match($this->StrongRegex[$marker], $Excerpt['text'], $matches))
        {
            $emphasis = 'strong';
        }
        elseif (preg_match($this->EmRegex[$marker], $Excerpt['text'], $matches))
        {
            $emphasis = 'em';
        }
        else
        {
            return;
        }

        return array(
            'extent' => strlen($matches[0]),
            'element' => array(
                'name' => $emphasis,
                'handler' => 'line',
                'text' => $matches[1],
            ),
        );
    }

    # ~

    # Link

    protected function inlineLink($Excerpt)
    {
        $element = array(
            'name' => 'a',
            'handler' => 'line',
            'text' => null,
            'attributes' => array(
                'href' => null,
                'title' => null,
            ),
        );

        $extent = 0;

        $remainder = $Excerpt['text'];

        if (preg_match('/\[((?:[^][]|(?R))*)\]/', $remainder, $matches))
        {
            $element['text'] = $matches[1];

            $extent += strlen($matches[0]);

            $remainder = substr($remainder, $extent);
        }
        else
        {
            return;
        }

        if (preg_match('/^[ ]?\(([ ]?<((?:[^<>]|\\\\.)*?)>[ ]?|((?:[^\s()]|\\\\.)*?))(?:[ ]+("(?:[^"]|\\\\.)*?"|\'(?:[^\']|\\\\.)*?\'|\((?:[^()]|\\\\.)*?\)))?[ ]?\)/', $remainder, $matches))
        {
            $extent += strlen($matches[0]);

            if (isset($matches[3]))
            {
                $url = $matches[3];
            }
            else
            {
                $url = $matches[2];
            }

            $element['attributes']['href'] = $url;

            if (isset($matches[4]))
            {
                $element['attributes']['title'] = substr($matches[4], 1, - 1);
            }
        }
        else
        {
            $id = strtolower($element['text']);

            if (preg_match('/^[ \t]*\[(.*?)\]/', $remainder, $matches))
            {
                $extent += strlen($matches[0]);

                $id = strtolower($matches[1]);
            }

            if ( ! isset($this->DefinitionData['Reference'][$id]))
            {
                return;
            }

            $Data = $this->DefinitionData['Reference'][$id];

            $element['attributes']['href'] = $Data['url'];

            if (isset($Data['title']))
            {
                $element['attributes']['title'] = $Data['title'];
            }
        }

        return array(
            'extent' => $extent,
            'element' => $element,
        );
    }

    # ~

    # Image

    protected function inlineImage($Excerpt)
    {
        if ( ! isset($Excerpt['text'][1]) or $Excerpt['text'][1] !== '[')
        {
            return;
        }

        $Excerpt['text'] = substr($Excerpt['text'], 1);

        $Link = $this->inlineLink($Excerpt);

        if ($Link === null)
        {
            return;
        }

        $Inline = array(
            'extent' => $Link['extent'] + 1,
            'element' => array(
                'name' => 'img',
                'attributes' => array(
                    'src' => $Link['element']['attributes']['href'],
                    'alt' => $Link['element']['text'],
                ),
            ),
        );

        if (isset($Link['element']['attributes']['title']))
        {
            $Inline['element']['attributes']['title'] = $Link['element']['attributes']['title'];
        }

        return $Inline;
    }

    # ~

    # Code

    protected function inlineCode($Excerpt)
    {
        if (preg_match('/^(`+)([^`]|[^`][\\s\\S]*?[^`])\\1(?!`)/', $Excerpt['text'], $matches))
        {
            $text = $matches[2];
            $text = preg_replace('/[ \t]*\n[ \t]*/', ' ', $text);

            return array(
                'extent' => strlen($matches[0]),
                'element' => array(
                    'name' => 'code',
                    'text' => $text,
                ),
            );
        }
    }

    # ~

    # Hard Break

    protected function inlineHardBreak($Excerpt)
    {
        if (isset($Excerpt['text'][2]) and $Excerpt['text'][2] === "\n" and preg_match('/^[ \t]*\\\\[ \t]*\n/', $Excerpt['text'], $matches))
        {
            return array(
                'extent' => strlen($matches[0]),
                'markup' => '<br />' . "\n",
            );
        }

        if (isset($Excerpt['text'][2]) and $Excerpt['text'][2] === "\n" and preg_match('/^[ \t]*  [ \t]*\n/', $Excerpt['text'], $matches))
        {
            return array(
                'extent' => strlen($matches[0]),
                'markup' => '<br />' . "\n",
            );
        }
    }

    # ~

    # Soft Break

    protected function inlineSoftBreak($Excerpt)
    {
        if (isset($Excerpt['text'][1]) and $Excerpt['text'][1] === "\n")
        {
            return array(
                'extent' => 1,
                'markup' => "\n",
            );
        }
    }

    # ~

    # Escape Sequence

    protected function inlineEscapeSequence($Excerpt)
    {
        if (isset($Excerpt['text'][1]) and in_array($Excerpt['text'][1], $this->specialCharacters))
        {
            return array(
                'extent' => 2,
                'text' => $Excerpt['text'][1],
            );
        }
    }

    # ~

    # Url

    protected function inlineUrl($Excerpt)
    {
        if (isset($this->urlsLinked) and ! $this->urlsLinked)
        {
            return;
        }

        if (preg_match('/^<(https?:\/\/[^\s]+?)>/i', $Excerpt['text'], $matches))
        {
            $url = $matches[1];

            return array(
                'extent' => strlen($matches[0]),
                'element' => array(
                    'name' => 'a',
                    'text' => $url,
                    'attributes' => array(
                        'href' => $url,
                    ),
                ),
            );
        }
    }

    # ~

    # Email

    protected function inlineEmail($Excerpt)
    {
        if (isset($this->urlsLinked) and ! $this->urlsLinked)
        {
            return;
        }

        if (preg_match('/^<((mailto:)?[^\s]+?@[^\s]+?)>/i', $Excerpt['text'], $matches))
        {
            $url = $matches[1];

            if ( ! isset($matches[2]))
            {
                $url = 'mailto:' . $url;
            }

            return array(
                'extent' => strlen($matches[0]),
                'element' => array(
                    'name' => 'a',
                    'text' => $matches[1],
                    'attributes' => array(
                        'href' => $url,
                    ),
                ),
            );
        }
    }

    #
    # Headers
    #

    # ~

    # Setext

    # ~

    # Atx

    #
    # Other Methods
    #

    protected function addBlock(array $Block)
    {
        $this->BlockStack []= $Block;
    }

    #

    protected function element(array $Element)
    {
        $markup = '<' . $Element['name'];

        if (isset($Element['attributes']))
        {
            foreach ($Element['attributes'] as $name => $value)
            {
                if ($value === null)
                {
                    continue;
                }

                $markup .= ' ' . $name . '="' . $this->escape($value) . '"';
            }
        }

        if (isset($Element['text']))
        {
            $markup .= '>';

            if (isset($Element['handler']))
            {
                $markup .= $this->{$Element['handler']}($Element['text']);
            }
            else
            {
                $markup .= $this->escape($Element['text']);
            }

            $markup .= '</' . $Element['name'] . '>';
        }
        else
        {
            $markup .= ' />';
        }

        return $markup;
    }

    protected function elements(array $Elements)
    {
        $markup = '';

        foreach ($Elements as $Element)
        {
            $markup .= "\n" . $this->element($Element);
        }

        $markup .= "\n";

        return $markup;
    }

    #

    protected function line($text)
    {
        $markup = $this->inline($text);

        return $markup;
    }

    protected function li($lines)
    {
        $markup = $this->lines($lines);

        $trimmedMarkup = trim($markup);

        if ( ! in_array('', $lines) and substr($trimmedMarkup, 0, 3) === '<p>')
        {
            $markup = $trimmedMarkup;
            $markup = substr($markup, 3);

            $position = strpos($markup, "</p>");

            $markup = substr_replace($markup, '', $position, 4);
        }

        return $markup;
    }

    #

    protected function replaceTabs($text)
    {
        $function = function ($matches)
        {
            $width = 4 - strlen($matches[1]) % 4;

            return $matches[1] . str_repeat(' ', $width);
        };

        return preg_replace_callback('/(^|\G)[^\n\t]*\t/', $function, $text);
    }

    # ~

    protected function escape($text)
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    #
    # Data
    #

    # Types

    protected $unmarkedBlockTypes = array(
        'SetextHeader',
        'Table',
    );

    protected $markedBlockTypes = array(
        'Header',
        'Code',
        'FencedCode',
        'Quote',
        'List',
        'Reference',
    );

    protected $inlineTypes = array(
        '!' => array('Image'),
        '*' => array('Emphasis'),
        '_' => array('Emphasis'),
        '`' => array('Code'),
        '[' => array('Link'),
        '<' => array('Url', 'Email'),
        '\\' => array('EscapeSequence'),
    );

    # ~

    protected $inlineMarkerList = '!*_`[<\\';

    # ~

    # Extent

    protected $BlockStack = array();

    # ~

    # Regex

    protected $StrongRegex = array(
        '*' => '/^[*]{2}((?:\\\\\*|[^*]|[*][^*]*[*])+?)[*]{2}(?![*])/s',
        '_' => '/^__((?:\\\\_|[^_]|_[^_]*_)+?)__(?!_)/s',
    );

    protected $EmRegex = array(
        '*' => '/^[*]((?:\\\\\*|[^*]|[*][*][^*]+?[*][*])+?)[*](?![*])/s',
        '_' => '/^_((?:\\\\_|[^_]|__[^_]*__)+?)_(?!_)\b/s',
    );

    # ~

    # Characters

    protected $specialCharacters = array(
        '\\', '`', '*', '_', '{', '}', '[', ']', '(', ')', '>', '#', '+', '-', '.', '!',
    );

    # ~

    # Deprecated Methods

    function parse($text)
    {
        $markup = $this->text($text);

        return $markup;
    }
}
