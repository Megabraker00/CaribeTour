<?php

namespace App\Console\Commands;

use App\Support\CardImage;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

class WriteCardImages extends Command
{
    protected $signature = 'images:cards';

    protected $description = 'Genera copias WebP más ligeras de las fotos públicas para tarjetas y fichas';

    public function handle(): int
    {
        $root = public_path('images');
        if (!is_dir($root)) {
            $this->error('No existe public/images.');

            return self::FAILURE;
        }

        $photos = 0;
        $copies = 0;
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if (!$file instanceof SplFileInfo || !$file->isFile()) {
                continue;
            }

            $relative = 'images/'.ltrim(str_replace('\\', '/', substr($file->getPathname(), strlen($root))), '/');
            if (!CardImage::shouldProcess($relative)) {
                continue;
            }

            $photos++;
            foreach ([CardImage::TOUR, CardImage::CARD, CardImage::HERO] as $width) {
                if (CardImage::write($relative, $width) !== null) {
                    $copies++;
                }
            }
        }

        $this->info('Fotos revisadas: '.$photos.'. Copias ligeras: '.$copies.'.');

        return self::SUCCESS;
    }
}
