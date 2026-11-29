<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class ImageService
{
    /**
     * Convert an uploaded image to WebP and store it on the given disk.
     * Falls back to storing the original file if conversion is not supported (e.g. .ico).
     */
    public function storeAsWebp(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $quality = 85
    ): string {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'ico') {
            return $file->store($directory, $disk);
        }

        $manager = new ImageManager(new Driver());
        $image = $manager->decodePath($file->getRealPath());
        $encoded = $image->encode(new WebpEncoder($quality));

        $filename = Str::random(40) . '.webp';
        $path = trim($directory, '/') . '/' . $filename;

        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }
}
