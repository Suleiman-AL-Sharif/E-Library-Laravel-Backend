<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTableSeeder extends Seeder
{
    public function run(): void
    {
        $usersData = [
            [
                'name' => 'Ahmad Ali',
                'email' => 'p@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Damascus, Syria',
                'type' => 'Project Manager',
            ],
            [
                'name' => 'Sara Ibrahim',
                'email' => 'w@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Aleppo, Syria',
                'type' => 'Warehouse',
            ],
            [
                'name' => 'Khaled Yousef',
                'email' => 's1@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Homs, Syria',
                'type' => 'Supply',
            ],
            [
                'name' => 'Lina Ahmad',
                'email' => 's2@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Latakia, Syria',
                'type' => 'Support',
            ],
            [
                'name' => 'Omar Nasser',
                'email' => 'omar@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Tartus, Syria',
                'type' => 'Maintenance',
            ],
            [
                'name' => 'Rania Fadi',
                'email' => 'w2@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Daraa, Syria',
                'type' => 'Warehouse',
            ],
            [
                'name' => 'Rania Fadi',
                'email' => 'rania@gmail.com',
                'password' => Hash::make('123'),
                'address' => 'Daraa, Syria',
                'type' => 'Warehouse',
            ],
        ];

        // إنشاء المستخدمين
        $createdUsers = [];
        foreach ($usersData as $userData) {
            $createdUsers[] = User::create($userData);
        }

        // جلب المستودعات
        $warehouses = Warehouse::all();

        // ربط أول 6 مستخدمين من نوع Warehouse مع كل مستودع
        $warehouseManagers = array_filter($createdUsers, function ($user) {
            return $user->type === 'Warehouse';
        });

        // التأكد أن عدد المستخدمين والمستودعات متساوٍ
        $warehouses = $warehouses->take(count($warehouseManagers));

        foreach (array_values($warehouseManagers) as $index => $user) {
            $warehouse = $warehouses[$index] ?? null;
            if ($warehouse) {
                // إضافة السجل لجدول الربط pivot
                DB::table('warehouse_users')->insert([
                    'user_id' => $user->id,
                    'warehouse_id' => $warehouse->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}