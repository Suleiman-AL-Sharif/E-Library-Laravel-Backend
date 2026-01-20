<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GovernoratesTableSeeder extends Seeder
{
    public function run()
    {
        $governorates = [
            'Damascus',
            'Aleppo',
            'Homs',
            'Hama',
            'Latakia',
            'Tartus',
            'Idlib',
            'Daraa',
            'Quneitra',
            'As-Suwayda',
            'Deir ez-Zor',
            'Al-Hasakah',
            'Raqqa'
        ];

        foreach ($governorates as $name) {
            DB::table('governorates')->insert([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
