<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Branch;
use App\Models\Stock;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        // Get first warehouse to determine branch_id (usually 1)
        // Or use default branch_id = 1
        $branchId = 1;

        // Get all warehouses
        $warehouses = Warehouse::all();

        // Get all products
        $products = Product::all();

        // Create stock entries for each product in each warehouse
        foreach ($warehouses as $warehouse) {
            foreach ($products as $product) {
                Stock::firstOrCreate(
                    [
                        'branch_id'    => $branchId,
                        'warehouse_id' => $warehouse->id,
                        'product_id'   => $product->id,
                    ],
                    [
                        'qty'          => $product->initial_stock ?? 0,
                        'reserved_qty' => 0,
                    ]
                );
            }
        }

        $this->command->info('Stock entries created for all products in all warehouses!');
    }
}
