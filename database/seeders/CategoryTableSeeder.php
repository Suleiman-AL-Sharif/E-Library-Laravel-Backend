<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    public function run()
    {
        $productCategory = [
          'Fresh coffee',
          'Vacuum coffee',
          'Arabic sweets',
           'Chocolate',
          'Al-Attar products',
           'Drinks'
         ];


        foreach ($productCategory as $type) {
            DB::table('categories')->insert([
                'type' => $type,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
