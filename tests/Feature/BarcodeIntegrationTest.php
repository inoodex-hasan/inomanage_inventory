<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\BarcodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarcodeIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_barcode_service_generates_unique_team_code_and_renders_svg_and_png(): void
    {
        $user = User::factory()->withPersonalTeam()->create();
        $team = $user->currentTeam;

        $service = app(BarcodeService::class);
        $code = $service->generateUniqueForTeam($team->id);

        $expectedPrefix = 'IN' . str_pad((string) $team->id, 4, '0', STR_PAD_LEFT);
        $this->assertStringStartsWith($expectedPrefix, $code);
        $this->assertSame(12, strlen($code));

        $svg = $service->renderSvg($code);
        $this->assertStringContainsString('<svg', $svg);

        $png = $service->renderPngBase64($code);
        $this->assertStringStartsWith('data:image/png;base64,', $png);
    }

    public function test_generate_barcode_endpoint_returns_unique_code(): void
    {
        $user = User::factory()->withPersonalTeam()->create();
        $user->current_team_id = $user->currentTeam->id;
        $user->save();

        $response = $this->actingAs($user)->getJson(route('products.generate-barcode'));

        $response->assertOk()
            ->assertJsonStructure(['barcode']);

        $expectedPrefix = 'IN' . str_pad((string) $user->current_team_id, 4, '0', STR_PAD_LEFT);
        $this->assertStringStartsWith($expectedPrefix, $response->json('barcode'));
    }

    public function test_barcode_must_be_unique_within_same_team_but_allowed_across_different_teams(): void
    {
        $userA = User::factory()->withPersonalTeam()->create();
        $userA->current_team_id = $userA->currentTeam->id;
        $userA->save();

        $userB = User::factory()->withPersonalTeam()->create();
        $userB->current_team_id = $userB->currentTeam->id;
        $userB->save();

        // Team A creates a product with barcode BC-1001
        $this->actingAs($userA)->post(route('products.store'), [
            'name' => 'Alpha Scanner',
            'sku' => 'SKU-A1',
            'barcode' => 'BC-1001',
            'unit' => 'pcs',
            'cost_price' => 10,
            'selling_price' => 20,
            'reorder_level' => 1,
            'reorder_quantity' => 5,
        ])->assertRedirect(route('products.index'));

        // Same team A cannot reuse BC-1001
        $this->actingAs($userA)->post(route('products.store'), [
            'name' => 'Alpha Duplicate',
            'sku' => 'SKU-A2',
            'barcode' => 'BC-1001',
            'unit' => 'pcs',
            'cost_price' => 10,
            'selling_price' => 20,
            'reorder_level' => 1,
            'reorder_quantity' => 5,
        ])->assertSessionHasErrors(['barcode']);

        // Team B CAN use BC-1001
        $this->actingAs($userB)->post(route('products.store'), [
            'name' => 'Beta Scanner',
            'sku' => 'SKU-B1',
            'barcode' => 'BC-1001',
            'unit' => 'pcs',
            'cost_price' => 10,
            'selling_price' => 20,
            'reorder_level' => 1,
            'reorder_quantity' => 5,
        ])->assertRedirect(route('products.index'));
    }

    public function test_soft_deleting_product_clears_barcode_and_allows_reuse(): void
    {
        $user = User::factory()->withPersonalTeam()->create();
        $user->current_team_id = $user->currentTeam->id;
        $user->save();

        $product = Product::create([
            'team_id' => $user->current_team_id,
            'name' => 'Disposable Product',
            'sku' => 'DISP-001',
            'barcode' => 'BC-REUSE-1',
            'unit' => 'pcs',
            'cost_price' => 10,
            'unit_price' => 25,
            'selling_price' => 25,
            'reorder_level' => 0,
            'reorder_quantity' => 0,
            'is_active' => true,
        ]);

        $this->actingAs($user)->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertSoftDeleted('products', ['id' => $product->id, 'barcode' => null]);

        // Reusing the same barcode on a new product succeeds without 500 error
        $this->actingAs($user)->post(route('products.store'), [
            'name' => 'New Product',
            'sku' => 'DISP-002',
            'barcode' => 'BC-REUSE-1',
            'unit' => 'pcs',
            'cost_price' => 10,
            'selling_price' => 25,
            'reorder_level' => 0,
            'reorder_quantity' => 0,
        ])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'team_id' => $user->current_team_id,
            'sku' => 'DISP-002',
            'barcode' => 'BC-REUSE-1',
        ]);
    }

    public function test_product_and_variant_barcode_labels_pdf_generation_and_tenant_isolation(): void
    {
        $userA = User::factory()->withPersonalTeam()->create();
        $userA->current_team_id = $userA->currentTeam->id;
        $userA->save();

        $userB = User::factory()->withPersonalTeam()->create();
        $userB->current_team_id = $userB->currentTeam->id;
        $userB->save();

        $product = Product::create([
            'team_id' => $userA->current_team_id,
            'name' => 'Barcode Test Item',
            'sku' => 'LBL-001',
            'barcode' => 'IN0001123456',
            'unit' => 'pcs',
            'cost_price' => 50,
            'unit_price' => 120,
            'selling_price' => 120,
            'reorder_level' => 5,
            'reorder_quantity' => 10,
            'has_variants' => true,
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'team_id' => $userA->current_team_id,
            'product_id' => $product->id,
            'name' => 'Black / L',
            'sku' => 'LBL-001-BLK-L',
            'barcode' => 'IN0001654321',
            'unit_price' => 135,
            'is_active' => true,
        ]);

        foreach (['thermal_50x25', 'thermal_38x25', 'a4_sheet'] as $size) {
            $res = $this->actingAs($userA)->get(route('products.barcode-labels', [
                'product' => $product->id,
                'qty' => 4,
                'size' => $size,
            ]));
            $res->assertOk();
            $res->assertHeader('Content-Type', 'application/pdf');
        }

        // Variant label PDF
        $variantRes = $this->actingAs($userA)->get(route('products.barcode-labels', [
            'product' => $product->id,
            'variant_id' => $variant->id,
            'qty' => 2,
            'size' => 'thermal_50x25',
        ]));
        $variantRes->assertOk();
        $variantRes->assertHeader('Content-Type', 'application/pdf');

        // Cross-tenant access denied (BelongsToTenant global scope returns 404)
        $this->actingAs($userB)->get(route('products.barcode-labels', [
            'product' => $product->id,
        ]))->assertNotFound();
    }
}
