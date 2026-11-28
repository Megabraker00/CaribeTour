<?php

namespace App\Support;

/**
 * Copia pequeña en WebP para tarjetas y fotos grandes de la ficha.
 * El archivo original se conserva para la galería y las redes.
 */
final class CardImage
{
    public const TOUR = 602;

    public const CARD = 800;

    public const HERO = 1280;

    public static function tour(?string $relativePath): string
    {
        return self::asset($relativePath, self::TOUR);
    }

    public static function card(?string $relativePath): string
    {
        return self::asset($relativePath, self::CARD);
    }

    public static function hero(?string $relativePath): string
    {
        return self::asset($relativePath, self::HERO);
    }

    public static function asset(?string $relativePath, int $maxWidth): string
    {
        return asset(self::relative($relativePath, $maxWidth));
    }

    public static function relative(?string $relativePath, int $maxWidth): string
    {
        $relativePath = self::normalize($relativePath);
        if ($relativePath === '') {
            return '';
        }

        $derivative = self::derivativeRelative($relativePath, $maxWidth);
        if (is_file(public_path($derivative))) {
            return $derivative;
        }

        return $relativePath;
    }

    public static function writeDisplayCopies(string $relativePath): void
    {
        self::write($relativePath, self::TOUR);
        self::write($relativePath, self::CARD);
        self::write($relativePath, self::HERO);
    }

    public static function write(string $relativePath, int $maxWidth): ?string
    {
        $relativePath = self::normalize($relativePath);
        if ($relativePath === '' || !self::shouldProcess($relativePath) || !function_exists('imagewebp')) {
            return null;
        }

        $source = public_path($relativePath);
        if (!is_file($source) || !self::insideImages($source)) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));
        if (!$image instanceof \GdImage) {
            return null;
        }

        $width = imagesx($image);
        $height = imagesy($image);
        if ($width < 1 || $height < 1 || ($width * $height) > 40_000_000) {
            imagedestroy($image);

            return null;
        }

        $targetWidth = min($maxWidth, $width);
        $targetHeight = $width > $maxWidth
            ? (int) max(1, round($height * ($maxWidth / $width)))
            : $height;

        if ($targetWidth !== $width || $targetHeight !== $height) {
            $resized = imagecreatetruecolor($targetWidth, $targetHeight);
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $targetWidth, $targetHeight, $transparent);
            imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        if (!imageistruecolor($image)) {
            $converted = imagecreatetruecolor(imagesx($image), imagesy($image));
            imagealphablending($converted, false);
            imagesavealpha($converted, true);
            imagecopy($converted, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
            imagedestroy($image);
            $image = $converted;
        }

        $derivative = self::derivativeRelative($relativePath, $maxWidth);
        $target = public_path($derivative);
        $written = imagewebp($image, $target, 72);
        imagedestroy($image);

        if ($written !== true || !is_file($target)) {
            return null;
        }

        if (filesize($target) >= filesize($source)) {
            unlink($target);

            return null;
        }

        return $derivative;
    }

    public static function forget(?string $relativePath): void
    {
        $relativePath = self::normalize($relativePath);
        if ($relativePath === '') {
            return;
        }

        $directory = dirname(public_path($relativePath));
        $filename = pathinfo($relativePath, PATHINFO_FILENAME);
        $matches = glob($directory.'/'.self::globLiteral($filename).'.w*.webp');
        foreach ($matches ?: [] as $derivative) {
            if (is_file($derivative)) {
                unlink($derivative);
            }
        }
    }

    public static function shouldProcess(string $relativePath): bool
    {
        $relativePath = self::normalize($relativePath);
        if ($relativePath === '' || !str_starts_with($relativePath, 'images/')) {
            return false;
        }

        if (preg_match('/\.w\d+\.webp$/', $relativePath) === 1) {
            return false;
        }

        if (str_contains($relativePath, '/pending/')) {
            return false;
        }

        $extension = strtolower(pathinfo($relativePath, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return false;
        }

        $base = basename($relativePath);
        if (in_array($base, ['logo.png', 'site_bg.jpg'], true)) {
            return false;
        }

        return preg_match('/^(favicon|apple-touch-icon|android-chrome|mstile)/', $base) !== 1;
    }

    public static function derivativeRelative(string $relativePath, int $maxWidth): string
    {
        $relativePath = self::normalize($relativePath);
        $directory = pathinfo($relativePath, PATHINFO_DIRNAME);
        $filename = pathinfo($relativePath, PATHINFO_FILENAME);
        $prefix = $directory === '.' ? '' : $directory.'/';

        return $prefix.$filename.'.w'.$maxWidth.'.webp';
    }

    private static function normalize(?string $relativePath): string
    {
        if (!is_string($relativePath)) {
            return '';
        }

        $relativePath = str_replace('\\', '/', trim($relativePath));
        $relativePath = ltrim($relativePath, '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return '';
        }

        return $relativePath;
    }

    private static function insideImages(string $absolutePath): bool
    {
        $root = realpath(public_path('images'));
        $file = realpath($absolutePath);
        if ($root === false || $file === false) {
            return false;
        }

        return $file === $root || str_starts_with($file, $root.DIRECTORY_SEPARATOR);
    }

    private static function globLiteral(string $filename): string
    {
        return str_replace(
            ['\\', '*', '?', '[', ']'],
            ['\\\\', '\\*', '\\?', '\\[', '\\]'],
            $filename
        );
    }
}
