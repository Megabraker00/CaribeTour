<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * HTML de los editores (blog, ficha y destino).
 *
 * Conserva el formato semántico, tablas e imágenes, y elimina script, iframe
 * y cualquier atributo que no esté en la lista segura (incluidos on*).
 */
final class RichHtml
{
    private static ?HtmlSanitizer $sanitizer = null;

    public static function clean(mixed $html): string
    {
        if (!is_string($html)) {
            return '';
        }

        $html = trim($html);
        if ($html === '') {
            return '';
        }

        return self::sanitizer()->sanitize($html);
    }

    private static function sanitizer(): HtmlSanitizer
    {
        if (self::$sanitizer instanceof HtmlSanitizer) {
            return self::$sanitizer;
        }

        $config = (new HtmlSanitizerConfig())
            ->allowSafeElements()
            ->allowRelativeLinks()
            ->allowRelativeMedias()
            ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
            ->allowMediaSchemes(['http', 'https'])
            ->dropAttribute('id', '*')
            ->withMaxInputLength(1_000_000);

        foreach ([
            'script',
            'iframe',
            'object',
            'embed',
            'applet',
            'svg',
            'math',
            'form',
            'style',
            'link',
            'meta',
            'base',
            'frame',
            'frameset',
            'noscript',
        ] as $element) {
            $config = $config->dropElement($element);
        }

        return self::$sanitizer = new HtmlSanitizer($config);
    }
}
