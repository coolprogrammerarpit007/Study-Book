<?php

namespace App\Services;

class PaginationService
{
    public static function split(string $html): array
    {
        $dom = new \DOMDocument();
        @$dom->loadHTML('<body>'.$html.'</body>');

        $body = $dom->getElementsByTagName('body')->item(0);

        $pages = [];
        $buffer = '';

        foreach ($body->childNodes as $node) {

            // Ignore empty text nodes
            if ($node->nodeType === XML_TEXT_NODE &&
                trim($node->textContent) === '') {
                continue;
            }

            $buffer .= $dom->saveHTML($node);

            // Page limit (safe threshold)
            if (strlen(strip_tags($buffer)) >= 1200) {
                $pages[] = $buffer;
                $buffer = '';
            }
        }

        // 🔥 THIS IS THE IMPORTANT PART
        if (trim(strip_tags($buffer)) !== '') {
            $pages[] = $buffer;
        }

        return $pages;
    }
}
