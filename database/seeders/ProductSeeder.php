<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Product::create([
                'name' => "Sản phẩm iPhone 15 Pro Max số $i",
                'sku' => "IP15-PM-" . str_pad($i, 3, '0', STR_PAD_LEFT),
                'price' => rand(1000, 3000) * 10000,
                'quantity' => rand(5, 50),
                'description' => "Mô tả chi tiết cho sản phẩm iPhone 15 Pro Max số $i"
            ]);
        }
    }
}