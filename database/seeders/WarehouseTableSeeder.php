<?php

namespace Database\Seeders;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;

class WarehouseTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $warehouses = [
            [
                'name' => 'WH1',
                'governorate_id' => 1,
                'phone' => '096700000001',
            ],
            [
                'name' => 'WH2',
                'governorate_id' => 1,
                'phone' => '096700000001',
            ],
            [
                'name' => 'WH3',
                'governorate_id' => 2,
                'phone' => '096700000001',
            ],
            [
                'name' => 'WH4',
                'governorate_id' => 3,
                'phone' => '096700000001',
            ],
            [
                'name' => 'WH5',
                'governorate_id' => 6,
                'phone' => '096700000001',
            ],
            [
                'name' => 'WH6',
                'governorate_id' => 6,
                'phone' => '096700000001',
            ],
        ];

        // جلب كل المنتجات مرة واحدة لتحسين الأداء
        $products = Product::all();

        foreach ($warehouses as $warehouseData) {
            $warehouse = Warehouse::create($warehouseData);

            foreach ($products as $product) {
                Inventory::create([
                    'warehouse_id' => $warehouse->id,
                    'product_id' => $product->id,
                    'size' => 200,
                    'amount' => 50,
                ]);
            }
        }
    }
}
