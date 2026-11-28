<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoryProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('category_product')->insert([
            [
                'category_name' => 'Makanan US',
                'description'   => 'Berisikan list makanan sedap khas Eropa',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'category_name' => 'Makanan Asia',
                'description'   => 'Berisikan list makanan sedap khas Asia',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'category_name' => 'Makanan Ringan',
                'description'   => 'Berisikan list makanan ringan',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}