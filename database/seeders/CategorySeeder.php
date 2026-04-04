<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['id' => 1, 'Name' => 'Running', 'image' => '2148259478.jpg'],
            ['id' => 2, 'Name' => 'Basketball', 'image' => '2147925193.jpg'],
            ['id' => 3, 'Name' => 'Lifestyle', 'image' => 'Background.jpg'],
            ['id' => 4, 'Name' => 'Skateboarding', 'image' => 'Background4.jpg'],
            ['id' => 5, 'Name' => 'Training', 'image' => 'Background2.jpg'],
            ['id' => 6, 'Name' => 'Casual', 'image' => 'Background3.jpg'],
        ]);
    }
}