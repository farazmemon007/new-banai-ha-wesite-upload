<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;

class WarehouseProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get all warehouses
        $warehouses = Warehouse::all();
        $warehouseCount = $warehouses->count();

        // Get all products
        $products = Product::all();

        // Distribute initial_stock equally across warehouses
        foreach ($products as $product) {
            $totalStock = $product->initial_stock ?? 0;
            $stockPerWarehouse = intdiv($totalStock, $warehouseCount); // Integer division
            $remainder = $totalStock % $warehouseCount; // Remaining stock

            foreach ($warehouses as $index => $warehouse) {
                // Give extra 1 unit to first warehouse if there's remainder
                $quantity = $stockPerWarehouse + ($index < $remainder ? 1 : 0);

                // Check if stock exists, if not create it
                $exists = DB::table('warehouse_stocks')
                    ->where('warehouse_id', $warehouse->id)
                    ->where('product_id', $product->id)
                    ->exists();

                if (!$exists) {
                    DB::table('warehouse_stocks')->insert([
                        'warehouse_id' => $warehouse->id,
                        'product_id'   => $product->id,
                        'quantity'     => $quantity,
                        'price'        => $product->price ?? 0,
                        'remarks'      => 'Initial stock distributed',
                        'created_at'   => now(),
                        'updated_at'   => now(),
                    ]);
                }
            }
        }

        $this->command->info('Products added to all warehouses successfully!');
    }
}
