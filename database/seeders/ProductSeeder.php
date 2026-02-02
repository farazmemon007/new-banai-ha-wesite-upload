<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Unit;
use App\Models\Brand;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        /* ================= MASTER ================= */

        $category = Category::firstOrCreate([
            'name' => 'Electronics'
        ]);

        $subCategory = Subcategory::firstOrCreate([
            'category_id' => $category->id,
            'name'        => 'Air-Condition (AC)'
        ]);

        $unit = Unit::firstOrCreate([
            'name' => 'Piece'
        ]);

        $brand = Brand::firstOrCreate([
            'name' => 'Samsung'
        ]);

        /* ================= AUTO VALUES ================= */

        $lastId = Product::max('id') ?? 0;
        $nextId = $lastId + 1;

        Product::create([
            'creater_id'       => 1,

            'category_id'      => $category->id,
            'sub_category_id'  => $subCategory->id,
            'brand_id'         => $brand->id,

            'is_part'          => 0,
            'is_assembled'     => 0,

            'item_code'        => 'ITEM-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
            'unit_id'          => $unit->id,

            'item_name'        => 'Samsung AC 1.5 Ton',

            // 🔴 REQUIRED FIELDS (STRICT DB)
            'model'            => 'AC-' . $nextId,
            'hs_code'          => '841510',
            'pack_type'        => 'Box',
            'pack_qty'         => 1,
            'piece_per_pack'   => 1,
            'loose_piece'      => 0,   // ✅ FINAL REQUIRED FIELD

            // BUSINESS FIELDS
            'color'            => json_encode(['White']),

            'price'            => 150000,
            'wholesale_price'  => 145000,

            'initial_stock'    => 20,
            'alert_quantity'   => 5,

            'barcode_path'     => rand(100000000000, 999999999999),

            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        /* ================= STAND FAN ================= */
        $nextId++;
        Product::create([
            'creater_id'       => 1,
            'category_id'      => $category->id,
            'sub_category_id'  => $subCategory->id,
            'brand_id'         => $brand->id,

            'is_part'          => 0,
            'is_assembled'     => 0,

            'item_code'        => 'ITEM-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
            'unit_id'          => $unit->id,

            'item_name'        => 'Stand Fan 18 Inch',

            'model'            => 'FAN-18-STD',
            'hs_code'          => '841420',
            'pack_type'        => 'Box',
            'pack_qty'         => 10,
            'piece_per_pack'   => 1,
            'loose_piece'      => 0,

            'color'            => json_encode(['Black']),

            'price'            => 3500,
            'wholesale_price'  => 3200,

            'initial_stock'    => 50,
            'alert_quantity'   => 10,

            'barcode_path'     => rand(100000000000, 999999999999),

            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        /* ================= MOTOR ================= */
        $nextId++;
        Product::create([
            'creater_id'       => 1,
            'category_id'      => $category->id,
            'sub_category_id'  => $subCategory->id,
            'brand_id'         => $brand->id,

            'is_part'          => 0,
            'is_assembled'     => 0,

            'item_code'        => 'ITEM-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
            'unit_id'          => $unit->id,

            'item_name'        => '1 HP Electric Motor',

            'model'            => 'MOTOR-1HP',
            'hs_code'          => '850140',
            'pack_type'        => 'Box',
            'pack_qty'         => 25,
            'piece_per_pack'   => 1,
            'loose_piece'      => 0,

            'color'            => json_encode(['Blue']),

            'price'            => 8500,
            'wholesale_price'  => 8000,

            'initial_stock'    => 25,
            'alert_quantity'   => 5,

            'barcode_path'     => rand(100000000000, 999999999999),

            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        /* ================= LAPTOP ================= */
        $nextId++;
        Product::create([
            'creater_id'       => 1,
            'category_id'      => $category->id,
            'sub_category_id'  => $subCategory->id,
            'brand_id'         => $brand->id,

            'is_part'          => 0,
            'is_assembled'     => 0,

            'item_code'        => 'ITEM-' . str_pad($nextId, 4, '0', STR_PAD_LEFT),
            'unit_id'          => $unit->id,

            'item_name'        => 'Dell Inspiron 15 Laptop',

            'model'            => 'DELL-INS-15',
            'hs_code'          => '847050',
            'pack_type'        => 'Box',
            'pack_qty'         => 15,
            'piece_per_pack'   => 1,
            'loose_piece'      => 0,

            'color'            => json_encode(['Silver']),

            'price'            => 85000,
            'wholesale_price'  => 80000,

            'initial_stock'    => 15,
            'alert_quantity'   => 3,

            'barcode_path'     => rand(100000000000, 999999999999),

            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
}
