<?php

namespace Database\Seeders;

use App\Models\CategoryProduct;
use Illuminate\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        CategoryProduct::create([
            'category_name' => 'Makanan US',
            'description'   => 'Berisikan list makanan sedap khas Eropa',
        ]);

        CategoryProduct::create([
            'category_name' => 'Makanan Asia',
            'description'   => 'Berisikan list makanan sedap khas Asia',
        ]);

        CategoryProduct::create([
            'category_name' => 'Makanan Ringan',
            'description'   => 'Berisikan list makanan ringan',
        ]);
    }
}