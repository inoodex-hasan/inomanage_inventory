<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use Picqer\Barcode\BarcodeGeneratorPNG;
use Picqer\Barcode\BarcodeGeneratorSVG;

class BarcodeService
{
    /**
     * Generate a tenant-scoped, collision-free Code 128 barcode.
     */
    public function generateUniqueForTeam(int $teamId): string
    {
        $teamPrefix = 'IN' . str_pad((string) $teamId, 4, '0', STR_PAD_LEFT);

        do {
            $barcode = $teamPrefix . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $existsInProducts = Product::withTrashed()
                ->where('team_id', $teamId)
                ->where('barcode', $barcode)
                ->exists();
            $existsInVariants = ProductVariant::withTrashed()
                ->where('team_id', $teamId)
                ->where('barcode', $barcode)
                ->exists();
        } while ($existsInProducts || $existsInVariants);

        return $barcode;
    }

    /**
     * Render a crisp vector SVG Code 128 barcode for web previews.
     */
    public function renderSvg(string $code, int $widthFactor = 2, int $height = 45): string
    {
        $generator = new BarcodeGeneratorSVG();

        return $generator->getBarcode($code, $generator::TYPE_CODE_128, $widthFactor, $height);
    }

    /**
     * Render a PNG data URI Code 128 barcode for reliable mPDF / label grid rendering.
     */
    public function renderPngBase64(string $code, int $widthFactor = 2, int $height = 45): string
    {
        $generator = new BarcodeGeneratorPNG();
        $binary = $generator->getBarcode($code, $generator::TYPE_CODE_128, $widthFactor, $height);

        return 'data:image/png;base64,' . base64_encode($binary);
    }
}
