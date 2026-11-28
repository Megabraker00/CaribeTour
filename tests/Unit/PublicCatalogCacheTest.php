<?php

namespace Tests\Unit;

use App\Support\PublicCatalogCache;
use Tests\TestCase;

class PublicCatalogCacheTest extends TestCase
{
    public function test_a_listing_is_reused_until_the_catalog_changes(): void
    {
        $calls = 0;
        $read = function () use (&$calls) {
            $calls++;

            return 'listado-'.$calls;
        };

        $this->assertSame('listado-1', PublicCatalogCache::remember('demo', $read));
        $this->assertSame('listado-1', PublicCatalogCache::remember('demo', $read));
        $this->assertSame(1, $calls);

        PublicCatalogCache::flush();

        $this->assertSame('listado-2', PublicCatalogCache::remember('demo', $read));
        $this->assertSame(2, $calls);
    }
}
