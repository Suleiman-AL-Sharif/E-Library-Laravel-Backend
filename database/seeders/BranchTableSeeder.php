<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Product;
use App\Models\ProductInBranch;
use App\Models\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Medan',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Shalaan',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Qassaa',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Mazzah',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Kafarsousa',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Sham Center',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Damascino',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Family Market',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'City Mart',
                'date' => now(),
                'governorate_id' => 1,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Zeraa',
                'date' => now(),
                'governorate_id' => 5,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Sulibah',
                'date' => now(),
                'governorate_id' => 5,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Shikh Daher',
                'date' => now(),
                'governorate_id' => 5,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Mogambo',
                'date' => now(),
                'governorate_id' => 2,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Express',
                'date' => now(),
                'governorate_id' => 2,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Panda Mall',
                'date' => now(),
                'governorate_id' => 2,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Tartus 1',
                'date' => now(),
                'governorate_id' => 6,
                'address' => '125465',
                'phone' => '096700000001',
            ],
            [
                'name' => 'Tartus 2',
                'date' => now(),
                'governorate_id' => 6,
                'address' => '125465',

                'phone' => '096700000001',
            ],
        ];

        
        $products = Product::all();

        foreach ($branches as $branchesData) {
            $branch = Branch::create($branchesData);

            foreach ($products as $product) {
                ProductInBranch::create([
                    'branch_id' => $branch->id,
                    'product_id' => $product->id,
                    'size' => 200,
                    'amount' => 0,
                ]);
            }
        }
    }
}
