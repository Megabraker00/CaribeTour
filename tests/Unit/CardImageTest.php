<?php

namespace Tests\Unit;

use App\Support\CardImage;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class CardImageTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->directory = public_path('images/card-image-test');
        File::deleteDirectory($this->directory);
        File::makeDirectory($this->directory, 0755, true);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);
        parent::tearDown();
    }

    public function test_a_large_photo_gets_a_smaller_card_copy_and_the_original_stays(): void
    {
        $relative = 'images/card-image-test/playa.jpg';
        $this->writeJpeg(public_path($relative), 1600, 1000);

        $originalSize = filesize(public_path($relative));
        $card = CardImage::write($relative, CardImage::CARD);

        $this->assertSame('images/card-image-test/playa.w800.webp', $card);
        $this->assertFileExists(public_path($relative));
        $this->assertLessThan($originalSize, filesize(public_path($card)));
        $this->assertLessThanOrEqual(CardImage::CARD, getimagesize(public_path($card))[0]);
        $this->assertStringContainsString('playa.w800.webp', CardImage::card($relative));
    }

    public function test_forgetting_a_photo_removes_only_its_copies(): void
    {
        $relative = 'images/card-image-test/playa.jpg';
        $this->writeJpeg(public_path($relative), 1600, 900);
        CardImage::writeDisplayCopies($relative);

        $this->assertFileExists(public_path('images/card-image-test/playa.w602.webp'));
        $this->assertFileExists(public_path('images/card-image-test/playa.w800.webp'));
        $this->assertFileExists(public_path('images/card-image-test/playa.w1280.webp'));
        $this->assertSame(CardImage::TOUR, getimagesize(public_path('images/card-image-test/playa.w602.webp'))[0]);

        CardImage::forget($relative);

        $this->assertFileExists(public_path($relative));
        $this->assertFileDoesNotExist(public_path('images/card-image-test/playa.w602.webp'));
        $this->assertFileDoesNotExist(public_path('images/card-image-test/playa.w800.webp'));
        $this->assertFileDoesNotExist(public_path('images/card-image-test/playa.w1280.webp'));
    }

    public function test_a_missing_copy_keeps_the_original_address(): void
    {
        $this->assertSame('images/no-existe.jpg', CardImage::relative('images/no-existe.jpg', CardImage::CARD));
    }

    private function writeJpeg(string $path, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        for ($y = 0; $y < $height; $y += 8) {
            for ($x = 0; $x < $width; $x += 8) {
                $color = imagecolorallocate($image, ($x * 3) % 256, ($y * 5) % 256, ($x + $y) % 256);
                imagefilledrectangle($image, $x, $y, min($width, $x + 7), min($height, $y + 7), $color);
            }
        }
        imagejpeg($image, $path, 95);
        imagedestroy($image);
    }
}
