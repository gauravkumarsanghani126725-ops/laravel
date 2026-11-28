<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarehouseTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_warehouse_dashboard_with_products_and_metrics(): void
    {
        Product::factory()->create([
            'name' => 'Dell XPS 15',
            'quantity' => 15,
            'reorder_level' => 5,
        ]);

        Product::factory()->create([
            'name' => 'Logitech Mouse',
            'quantity' => 3,
            'reorder_level' => 10,
        ]);

        $response = $this->get(route('warehouse.index'));

        $response->assertStatus(200);
        $response->assertSee('Warehouse Inventory Dashboard');
        $response->assertSee('Dell XPS 15');
        $response->assertSee('Logitech Mouse');
        $response->assertSee('id="quickViewModal"', false);
        $response->assertSee('id="sidebarQuickStockModal"', false);
    }

    public function test_can_filter_warehouse_dashboard_by_status(): void
    {
        Product::factory()->create([
            'name' => 'High Stock Item',
            'quantity' => 50,
            'reorder_level' => 10,
        ]);

        Product::factory()->create([
            'name' => 'Critical Low Stock Item',
            'quantity' => 2,
            'reorder_level' => 10,
        ]);

        $response = $this->get(route('warehouse.index', ['status' => 'low_stock']));

        $response->assertStatus(200);
        $response->assertSee('Critical Low Stock Item');

        $filteredProducts = $response->viewData('products');
        $this->assertTrue($filteredProducts->contains('name', 'Critical Low Stock Item'));
        $this->assertFalse($filteredProducts->contains('name', 'High Stock Item'));
    }

    public function test_can_render_create_page(): void
    {
        $response = $this->get(route('warehouse.create'));

        $response->assertStatus(200);
        $response->assertSee('Add New Product');
        $response->assertSee('Product Details Form');
    }

    public function test_can_store_new_product_in_database(): void
    {
        $payload = [
            'name' => 'Mechanical Keyboard',
            'sku' => 'KB-900',
            'category' => 'Accessories',
            'quantity' => 25,
            'location' => 'Aisle 3, Shelf B',
            'reorder_level' => 8,
            'unit_price' => '89.99',
            'description' => 'RGB backlit mechanical keyboard',
        ];

        $response = $this->post(route('warehouse.store'), $payload);

        $response->assertRedirect(route('warehouse.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Mechanical Keyboard',
            'sku' => 'KB-900',
            'quantity' => 25,
        ]);
    }

    public function test_can_render_edit_page(): void
    {
        $product = Product::factory()->create([
            'name' => 'Test Gaming Mouse',
            'sku' => 'GM-111',
        ]);

        $response = $this->get(route('warehouse.edit', $product->id));

        $response->assertStatus(200);
        $response->assertSee('Edit Product');
        $response->assertSee('Test Gaming Mouse');
        $response->assertSee('GM-111');
    }

    public function test_can_update_product_data_successfully(): void
    {
        $product = Product::factory()->create([
            'name' => 'Old Product Name',
            'sku' => 'OLD-SKU-1',
            'quantity' => 10,
            'location' => 'Old Rack',
        ]);

        $updatedPayload = [
            'name' => 'Updated Product Name',
            'sku' => 'UPD-SKU-2',
            'category' => 'Electronics',
            'quantity' => 35,
            'location' => 'New Aisle 7, Rack C',
            'reorder_level' => 15,
            'unit_price' => '199.50',
            'description' => 'Updated specs description',
        ];

        $response = $this->put(route('warehouse.update', $product->id), $updatedPayload);

        $response->assertRedirect(route('warehouse.index'));
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name',
            'sku' => 'UPD-SKU-2',
            'quantity' => 35,
            'location' => 'New Aisle 7, Rack C',
        ]);
    }

    public function test_can_quick_adjust_stock_via_ajax(): void
    {
        $product = Product::factory()->create([
            'quantity' => 10,
            'reorder_level' => 5,
        ]);

        $response = $this->patchJson(route('warehouse.stock', $product->id), [
            'change' => 5,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'quantity' => 15,
            ],
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 15,
        ]);
    }

    public function test_can_delete_product_from_database(): void
    {
        $product = Product::factory()->create([
            'name' => 'Item to Delete',
        ]);

        $response = $this->delete(route('warehouse.destroy', $product->id));

        $response->assertRedirect(route('warehouse.index'));
        $this->assertDatabaseMissing('products', [
            'id' => $product->id,
        ]);
    }

    public function test_can_set_exact_stock_quantity_via_ajax(): void
    {
        $product = Product::factory()->create([
            'quantity' => 10,
            'reorder_level' => 5,
        ]);

        $response = $this->patchJson(route('warehouse.stock', $product->id), [
            'quantity' => 42,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'quantity' => 42,
            ],
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 42,
        ]);
    }

    public function test_can_export_inventory_csv_from_sidebar_function(): void
    {
        Product::factory()->create([
            'name' => 'Wireless Scanner',
            'sku' => 'SCN-500',
            'category' => 'Hardware',
            'quantity' => 12,
        ]);

        $response = $this->get(route('warehouse.export'));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $csvContent = $response->streamedContent();
        $this->assertStringContainsString('Wireless Scanner', $csvContent);
        $this->assertStringContainsString('SCN-500', $csvContent);
    }
}
