<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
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

        $sanitize = static fn (): string => self::sanitizer()->sanitize($html);

        try {
            if (self::cacheAvailable()) {
                return Cache::remember('rich-html.v1.'.hash('sha256', $html), now()->addDay(), $sanitize);
            }
        } catch (\Throwable) {
            // Sin la aplicación (tests unitarios) se filtra igual, solo que sin guardar el resultado.
        }

        return $sanitize();
    }

    private static function cacheAvailable(): bool
    {
        try {
            return app()->bound('cache');
        } catch (\Throwable) {
            return false;
        }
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
