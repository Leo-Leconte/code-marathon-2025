<?php

namespace App\Helpers;

class Markdown
{
    public static function parse($text)
    {
        if (!$text) {
            return '';
        }

        $text = e($text);
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
        $text = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $text);
        $text = preg_replace('/__(.+?)__/s', '<strong>$1</strong>', $text);
        $text = preg_replace('/_(.+?)_/s', '<em>$1</em>', $text);
        $text = preg_replace('/\n/s', '<br>', $text);

        return $text;
    }
}

