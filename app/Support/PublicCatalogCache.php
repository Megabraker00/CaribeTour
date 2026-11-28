<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

/**
 * Listados públicos (portada, destinos y el buscador) durante unos minutos.
 * Al guardar un tour, una salida, una categoría, un post o una diapositiva
 * se descarta la versión anterior.
 */
final class PublicCatalogCache
{
    public const TTL_SECONDS = 600;

    private const VERSION_KEY = 'public-catalog.version';

    public static function remember(string $key, callable $callback): mixed
    {
        $version = (int) Cache::get(self::VERSION_KEY, 1);

        return Cache::remember(
            self::VERSION_KEY.'.'.$version.'.'.$key,
            self::TTL_SECONDS,
            $callback
        );
    }

    public static function flush(): void
    {
        $version = (int) Cache::get(self::VERSION_KEY, 1);
        Cache::forever(self::VERSION_KEY, $version + 1);
    }
}
