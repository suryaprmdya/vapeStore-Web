<?php

namespace Database\Seeders;

use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'category_id' => 1,
            'name' => 'Oxva Xlim Pro',
            'slug' => 'oxva-xlim-pro',
            'price' => 350000,
            'stock' => 25,
            'description' => 'Compact pod system with adjustable airflow.',
        ]);

        Product::create([
            'category_id' => 2,
            'name' => 'Elfbar BC5000',
            'slug' => 'elfbar-bc5000',
            'price' => 150000,
            'stock' => 40,
            'description' => 'Disposable vape with multiple flavor options.',
        ]);
    }
}
