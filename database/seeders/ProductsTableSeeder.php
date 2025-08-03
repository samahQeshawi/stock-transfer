<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Admin;


class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $admin = Admin::first(); 

        Product::create([
            'name' => 'Laptop',
            'description' => 'High performance laptop',
            'price' => 1500.00,
            'stock_quantity' => 10,
            'status' => 'active',
            'image' => 'laptop.jpg',
            'barcode' => '1234567890123',
            'created_by' => $admin->id,
        ]);

        Product::create([
            'name' => 'Wireless Mouse',
            'description' => 'Ergonomic wireless mouse',
            'price' => 25.99,
            'stock_quantity' => 50,
            'status' => 'active',
            'image' => 'mouse.jpg',
            'barcode' => '2345678901234',
            'created_by' =>  $admin->id,
        ]);

        Product::create([
            'name' => 'Keyboard',
            'description' => 'Mechanical keyboard',
            'price' => 85.50,
            'stock_quantity' => 30,
            'status' => 'inactive',
            'image' => 'keyboard.jpg',
            'barcode' => '3456789012345',
            'created_by' =>  $admin->id,
        ]);

        Product::create([
            'name' => 'Mouse',
            'description' => 'Wireless mouse',
            'price' => 25.99,
            'stock_quantity' => 50,
            'status' => 'active',
            'image' => 'mouse.jpg',
            'barcode' => '3456789012345',
            'created_by' =>  $admin->id,
        ]);

        Product::create([
            'name' => 'smartphone',
            'description' => 'Latest model smartphone',
            'price' => 999.99,
            'stock_quantity' => 20,
            'status' => 'active',
            'image' => 'smartphone.jpg',
            'barcode' => '3456789012345',
            'created_by' =>  $admin->id,
        ]);
    }

}
