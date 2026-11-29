<?php

namespace Tests\Unit;

use App\Services\ImageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageServiceTest extends TestCase
{
    public function test_it_converts_raster_image_to_webp(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('product.png', 120, 120);
        $service = new ImageService();

        $path = $service->storeAsWebp($file, 'products/1', 'public', 85);

        $this->assertStringStartsWith('products/1/', $path);
        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        $contents = Storage::disk('public')->get($path);
        $this->assertStringStartsWith('RIFF', $contents);
        $this->assertSame('WEBP', substr($contents, 8, 4));
    }

    public function test_it_preserves_ico_files_without_conversion(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('favicon.ico', 1, 'image/x-icon');
        $service = new ImageService();

        $path = $service->storeAsWebp($file, 'site', 'public', 90);

        $this->assertStringStartsWith('site/', $path);
        $this->assertStringEndsWith('.ico', $path);
        Storage::disk('public')->assertExists($path);
    }
}
