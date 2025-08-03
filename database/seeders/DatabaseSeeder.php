<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            // look ups
            AdminsAndRolesSeeder::class,
            WarehousesTableSeeder::class,
            ProductsTableSeeder::class,
            DeliveryIntegrationsTableSeeder::class,
            StockTransfersTableSeeder::class,

        ]);
    }
}
