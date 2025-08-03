<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;
use App\Models\Admin;


class WarehousesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Admin::first(); 

        Warehouse::create([
            'name' => 'المستودع الرئيسي',
            'address' => 'الرياض - طريق الملك فهد',
            'contact_number' => '0550000000',
            'email' => 'main@warehouse.com',
            'status' => 'active',
            'manager_name' => 'أحمد السالم',
            'latitude' => 24.713552,
            'longitude' => 46.675296,
            'created_by' => $admin->id,
        ]);

        Warehouse::create([
            'name' => 'مستودع فرعي 1',
            'address' => 'جدة - حي النسيم',
            'contact_number' => '0551111111',
            'email' => 'branch1@warehouse.com',
            'status' => 'active',
            'manager_name' => 'سامي العتيبي',
            'latitude' => 21.543333,
            'longitude' => 39.172778,
            'created_by' => $admin->id,
        ]);

    }
}
