<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\Admin;

class AdminsAndRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
      public function run()
    {
        // إعداد الأدوار
        $roles = ['super_admin', 'warehouse_sender', 'warehouse_receiver'];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'admin']);
        }

        $admin = Admin::firstOrCreate(
            [   'email' => 'admin@example.com',
                'name' => 'Main Admin',
                'password' => Hash::make('123456'), 
                'phone' => '1234567890',
            ]
        );

        $admin->assignRole('super_admin');
    }
}
