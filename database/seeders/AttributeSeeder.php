<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttributeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('attributes')->insert([
            ['id' => 1, 'Name' => 'Color', 'value' => 'Black'],
            ['id' => 2, 'Name' => 'Color', 'value' => 'White'],
            ['id' => 3, 'Name' => 'Color', 'value' => 'Red'],
            ['id' => 4, 'Name' => 'Color', 'value' => 'Blue'],
            ['id' => 9, 'Name' => 'Material', 'value' => 'Leather'],
            ['id' => 10, 'Name' => 'Material', 'value' => 'Mesh'],
            ['id' => 11, 'Name' => 'Material', 'value' => 'Canvas'],
            ['id' => 12, 'Name' => 'Gender', 'value' => 'Men'],
            ['id' => 13, 'Name' => 'Gender', 'value' => 'Women'],
            ['id' => 14, 'Name' => 'Gender', 'value' => 'Unisex'],
            ['id' => 15, 'Name' => 'Purpose', 'value' => 'Running'],
            ['id' => 16, 'Name' => 'Purpose', 'value' => 'Basketball'],
            ['id' => 17, 'Name' => 'Purpose', 'value' => 'Lifestyle'],
            ['id' => 18, 'Name' => 'Purpose', 'value' => 'Skateboarding'],
            ['id' => 19, 'Name' => 'Season', 'value' => 'Summer'],
            ['id' => 20, 'Name' => 'Season', 'value' => 'All Season'],
        ]);
    }
}