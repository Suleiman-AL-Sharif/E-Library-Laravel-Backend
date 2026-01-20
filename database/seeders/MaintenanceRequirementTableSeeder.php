<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MaintenanceRequirementTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('maintenance_requirements')->insert([
            [
                'UM_id' => 1,
                'branch_id' => 1,
                'itemName' => 'coffee grinder',
                'employeeName' => 'Mohammd saleh',
                'faultType' => 'affect the sales process',
                'description' => 'The grinder is broken.',
                'status' => false,
                'priority' => 'High',
                'FDate' => null,
                'MNote' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'UM_id' => 2,
                'branch_id' => 1,
                'itemName' => 'Packaging bag',
                'employeeName' => 'Jamilah Joumaa',
                'faultType' => 'affect work tasks',
                'description' => 'Do not seal the bags.',
                'status' => false,
                'priority' => 'Medium',
                'FDate' => null,
                'MNote' => 'Reinstallation of OS required',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'UM_id' => 1,
                'branch_id' => 2,
                'itemName' => 'Air Conditioner',
                'employeeName' => 'Suliman Al-Sharif',
                'faultType' => 'Non-urgent',
                'description' => 'Frequent crash issues.',
                'status' => true,
                'priority' => 'Low',
                'FDate' => null,
                'MNote' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'UM_id' => 3,
                'branch_id' => 2,
                'itemName' => 'Projector',
                'employeeName' => 'Laial AL-Shofi',
                'faultType' => 'affect the sales process',
                'description' => 'Projector lamp not working.',
                'status' => false,
                'priority' => 'High',
                'FDate' => Carbon::now()->addDays(3),
                'MNote' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'UM_id' => 2,
                'branch_id' => 3,
                'itemName' => 'Faucet',
                'employeeName' => 'Jafar Saleh',
                'faultType' => 'affect work tasks',
                'description' => 'The faucet is broken.',
                'status' => false,
                'priority' => 'Medium',
                'FDate' => Carbon::now()->addDays(4),
                'MNote' => '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
       ]);
    }
}