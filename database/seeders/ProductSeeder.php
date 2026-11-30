<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name_product' => 'Jus Alpukat',
                'stock_product' => 10,
                'price_product' => 12000,
                'desc_product' => 'Produk contoh 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Jus Mangga',
                'stock_product' => 19,
                'price_product' => 15000,
                'desc_product' => 'Produk contoh 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Cireng',
                'stock_product' => 4,
                'price_product' => 5000,
                'desc_product' => 'Produk contoh 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name_product' => 'Batagor',
                'stock_product' => 8,
                'price_product' => 10000,
                'desc_product' => 'Produk contoh 4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}