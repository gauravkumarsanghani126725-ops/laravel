<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Dell XPS 15 Laptop',
                'sku' => 'DL-XPS-01',
                'category' => 'Electronics',
                'quantity' => 45,
                'location' => 'Aisle 1, Rack A',
                'reorder_level' => 10,
                'unit_price' => 1499.99,
                'description' => '15.6-inch UHD Intel Core i7 32GB RAM 1TB SSD with Thunderbolt 4',
            ],
            [
                'name' => 'Logitech MX Master 3S',
                'sku' => 'LOG-M-02',
                'category' => 'Accessories',
                'quantity' => 5,
                'location' => 'Aisle 2, Bin C',
                'reorder_level' => 15,
                'unit_price' => 99.00,
                'description' => 'Wireless Performance Mouse with Quiet Clicks and 8K DPI Sensor',
            ],
            [
                'name' => 'Ergonomic Office Chair',
                'sku' => 'FURN-CH-05',
                'category' => 'Furniture',
                'quantity' => 12,
                'location' => 'Aisle 5, Floor',
                'reorder_level' => 5,
                'unit_price' => 249.50,
                'description' => 'High-back breathable mesh chair with 3D adjustable armrests and lumbar support',
            ],
            [
                'name' => 'Keychron K2 Mechanical Keyboard',
                'sku' => 'KEY-K2-09',
                'category' => 'Accessories',
                'quantity' => 28,
                'location' => 'Aisle 2, Rack B',
                'reorder_level' => 8,
                'unit_price' => 89.99,
                'description' => '75% Layout Bluetooth Mechanical Keyboard with Gateron G Pro Brown switches',
            ],
            [
                'name' => 'Samsung 32" 4K Curved Monitor',
                'sku' => 'SAM-M32-11',
                'category' => 'Electronics',
                'quantity' => 3,
                'location' => 'Aisle 1, Rack C',
                'reorder_level' => 6,
                'unit_price' => 379.00,
                'description' => 'UHD Curved Smart Monitor with USB-C and built-in streaming apps',
            ],
            [
                'name' => 'Heavy Duty Steel Shelving Unit',
                'sku' => 'STOR-SH-44',
                'category' => 'Storage',
                'quantity' => 0,
                'location' => 'Aisle 6, Bay 2',
                'reorder_level' => 4,
                'unit_price' => 189.00,
                'description' => '5-Tier Industrial storage wire shelving unit with 2000 lbs capacity',
            ],
            [
                'name' => 'Cordless Power Drill 20V Max',
                'sku' => 'TOOL-DRL-78',
                'category' => 'Tools',
                'quantity' => 18,
                'location' => 'Aisle 4, Shelf 1',
                'reorder_level' => 8,
                'unit_price' => 129.99,
                'description' => 'Brushless compact drill kit with two 2.0Ah lithium-ion batteries and charger',
            ],
            [
                'name' => 'Thermal Shipping Label Printer',
                'sku' => 'PRN-TH-33',
                'category' => 'Office Supplies',
                'quantity' => 9,
                'location' => 'Aisle 3, Rack A',
                'reorder_level' => 10,
                'unit_price' => 159.00,
                'description' => 'High-speed 4x6 commercial direct thermal shipping barcode label printer',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }
    }
}
