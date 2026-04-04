<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('brands')->insert([
            ['id' => 1, 'Name' => 'Nike'],
            ['id' => 2, 'Name' => 'Adidas'],
            ['id' => 3, 'Name' => 'Puma'],
            ['id' => 4, 'Name' => 'New Balance'],
            ['id' => 5, 'Name' => 'Converse'],
            ['id' => 6, 'Name' => 'Vans'],
        ]);
    }
}