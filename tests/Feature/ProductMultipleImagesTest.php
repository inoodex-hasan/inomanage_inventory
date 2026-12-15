<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductMultipleImagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_product_with_multiple_images_converted_to_webp_and_primary_selected(): void
    {
        Storage::fake('public');

        $user = User::factory()->withPersonalTeam()->create();
        $user->current_team_id = $user->currentTeam->id;
        $user->save();

        $file1 = UploadedFile::fake()->image('front.png', 200, 200);
        $file2 = UploadedFile::fake()->image('side.jpg', 200, 200);
        $file3 = UploadedFile::fake()->image('back.png', 200, 200);

        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Multi Photo Gadget',
            'sku' => 'MPG-001',
            'unit' => 'pcs',
            'cost_price' => 100,
            'selling_price' => 180,
            'reorder_level' => 5,
            'reorder_quantity' => 10,
            'images' => [$file1, $file2, $file3],
            'primary_image_index' => 1,
        ]);

        $response->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'MPG-001')->firstOrFail();
        $images = ProductImage::where('product_id', $product->id)->orderBy('sort_order')->get();

        $this->assertCount(3, $images);
        foreach ($images as $img) {
            $this->assertStringEndsWith('.webp', $img->path);
            Storage::disk('public')->assertExists($img->path);
        }

        $this->assertFalse($images[0]->is_primary);
        $this->assertTrue($images[1]->is_primary);
        $this->assertFalse($images[2]->is_primary);
        $this->assertSame($images[1]->path, $product->image);
    }

    public function test_can_update_product_to_add_remove_and_switch_primary_images(): void
    {
        Storage::fake('public');

        $user = User::factory()->withPersonalTeam()->create();
        $user->current_team_id = $user->currentTeam->id;
        $user->save();

        $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Editable Photo Item',
            'sku' => 'EPI-001',
            'unit' => 'pcs',
            'cost_price' => 50,
            'selling_price' => 90,
            'reorder_level' => 2,
            'reorder_quantity' => 5,
            'images' => [
                UploadedFile::fake()->image('img1.png', 100, 100),
                UploadedFile::fake()->image('img2.png', 100, 100),
            ],
            'primary_image_index' => 0,
        ])->assertRedirect(route('products.index'));

        $product = Product::where('sku', 'EPI-001')->firstOrFail();
        $initialImages = ProductImage::where('product_id', $product->id)->orderBy('sort_order')->get();
        $removedPath = $initialImages[0]->path;

        // Remove the first image, add a third image, and make the new image primary
        $this->actingAs($user)->post(route('products.update.post', $product->id), [
            'name' => 'Editable Photo Item',
            'sku' => 'EPI-001',
            'unit' => 'pcs',
            'cost_price' => 50,
            'selling_price' => 90,
            'reorder_level' => 2,
            'reorder_quantity' => 5,
            'removed_image_ids' => [$initialImages[0]->id],
            'images' => [
                UploadedFile::fake()->image('img3.png', 100, 100),
            ],
            'primary_new_image_index' => 0,
        ])->assertRedirect(route('products.index'));

        Storage::disk('public')->assertMissing($removedPath);

        $product->refresh();
        $updatedImages = ProductImage::where('product_id', $product->id)->orderBy('sort_order')->get();

        $this->assertCount(2, $updatedImages);
        $this->assertFalse($updatedImages[0]->is_primary);
        $this->assertTrue($updatedImages[1]->is_primary);
        $this->assertSame($updatedImages[1]->path, $product->image);
        Storage::disk('public')->assertExists($updatedImages[1]->path);
    }
}
