<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryIntegration;
use App\Models\Admin;

class DeliveryIntegrationsTableSeeder extends Seeder
{
    public function run(): void
    {
    
        $admin = Admin::first(); 

        DeliveryIntegration::create([
            'name' => 'شركة الشحن السريع',
            'status' => 'active',
            'contact_email' => 'fastdelivery@example.com',
            'contact_phone' => '0123456789',
            'notes' => 'تعمل على مدار الساعة',
            'created_by' => $admin->id,
        ]);

        DeliveryIntegration::create([
            'name' => 'شحن الخليج',
            'status' => 'inactive',
            'contact_email' => 'gulfshipping@example.com',
            'contact_phone' => '0111111111',
            'notes' => 'متوقفة حاليًا',
            'created_by' => $admin->id,
        ]);
    }
}
