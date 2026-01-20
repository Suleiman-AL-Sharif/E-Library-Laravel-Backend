<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
      public function run(): void
    {
        $products = [
            [
                'name' => 'Red coffe',
                'category_id' => 1,
                'color' => 'red',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '500' ,
                'path' => 'assets/download.jpg'

            ],
            [
                'name' => 'Blue  coffe',
                'category_id' => 1,
                'color' => 'blue',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '300' ,
                 'path' => 'assets/download 1.jpg'
            ],
            [
                'name' => 'green coffe',
                'category_id' => 1,
                'color' => 'green',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '350' ,
                 'path' => 'assets/download.jpg'
            ],
            [
                'name' => 'Barazek',
                'category_id' => 3,
                'color' => 'black',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '700' ,
                 'path' => 'assets/download 2.jpg'
            ],
            [
                'name' => 'Mamool',
                'category_id' => 3,
                'color' => 'black',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '800' ,
                 'path' => 'assets/download 2.jpg'
            ],
            [
                'name' => 'Fruits',
                'category_id' => 6,
                'color' => 'pink',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '250' ,
                 'path' => 'assets/download.jpg'
            ],
             [
                'name' => 'Strawberry',
                'category_id' => 6,
                'color' => 'pink',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '250' ,
                 'path' => 'assets/download 1.jpg'
            ],
             [
                'name' => 'Orange',
                'category_id' => 6,
                'color' => 'pink',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '200' ,
                'path' => 'assets/download 1.jpg'
            ],
            [
                'name' => 'Mango',
                'category_id' => 6,
                'color' => 'pink',
                'description' => 'this product is very delicious and usually abundant.',
                'price' => '200' ,
                'path' => 'assets/download.jpg'
            ],
        ];

        foreach ($products as $products) {
            Product::create($products);
        }
    }
}