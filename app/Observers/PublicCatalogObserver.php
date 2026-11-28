<?php

namespace App\Observers;

use App\Support\PublicCatalogCache;

class PublicCatalogObserver
{
    public function saved(): void
    {
        PublicCatalogCache::flush();
    }

    public function deleted(): void
    {
        PublicCatalogCache::flush();
    }
}
