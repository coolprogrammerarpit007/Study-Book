<?php

namespace App\Services;

use HTMLPurifier;
use HTMLPurifier_Config;

class HtmlCleaner
{
    public static function clean(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();

        // Allows only safe printable tag
        $config->set('HTML.Allowed',
            'p,h1,h2,h3,strong,em,
             ul,ol,li,
             table,thead,tbody,tr,td,
             img[src|alt|width|height],
             br'
        );

        $config->set('CSS.AllowedProperties', []);

        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'data' => true,
        ]);

        return (new HTMLPurifier($config))->purify($html);
    }
}
