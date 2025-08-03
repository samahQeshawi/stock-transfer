<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockTransfer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Admin;
use App\Models\DeliveryIntegration;


class StockTransfersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $products = Product::all();
        $warehouses = Warehouse::all();
        $admins = Admin::all();
        $deliveryIntegrations = DeliveryIntegration::all();

        foreach (range(1, 10) as $i) {
            // اختار مستودعين مختلفين
            $fromWarehouse = $warehouses->random();
            $toWarehouse = $warehouses->where('id', '!=', $fromWarehouse->id)->random();

            $transfer = StockTransfer::create([
                'delivery_integration_id' => $deliveryIntegrations->random()->id ?? null,
                'warehouse_from_id' => $fromWarehouse->id,
                'warehouse_to_id' => $toWarehouse->id,
                'status' => 'new',
                'notes' => fake()->sentence,
                'created_by' => $admins->random()->id,
            ]);

            // اختار منتجات عشوائية لإرفاقها مع عملية النقل
            $productsToTransfer = $products->random(rand(1, 5));

            foreach ($productsToTransfer as $product) {
                $transfer->products()->create([
                    'product_id' => $product->id,
                    'quantity' => rand(1, 10),
                    'received_quantity' => rand(0, 10),
                    'damaged_quantity' => rand(0, 2),
                ]);
            }
        }
    }
}
