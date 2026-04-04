<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SizeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sizes')->insert([
            ['id' => 1, 'Number' => 36],
            ['id' => 2, 'Number' => 37],
            ['id' => 3, 'Number' => 38],
            ['id' => 4, 'Number' => 39],
            ['id' => 5, 'Number' => 40],
            ['id' => 6, 'Number' => 41],
            ['id' => 7, 'Number' => 42],
            ['id' => 8, 'Number' => 43],
            ['id' => 9, 'Number' => 44],
            ['id' => 10, 'Number' => 45],
            ['id' => 11, 'Number' => 46],
            ['id' => 12, 'Number' => 47],
            ['id' => 13, 'Number' => 48],
            ['id' => 28, 'Number' => 36],
            ['id' => 29, 'Number' => 37],
            ['id' => 30, 'Number' => 38],
            ['id' => 31, 'Number' => 39],
            ['id' => 32, 'Number' => 40],
            ['id' => 33, 'Number' => 41],
            ['id' => 34, 'Number' => 42],
            ['id' => 35, 'Number' => 43],
            ['id' => 36, 'Number' => 44],
            ['id' => 37, 'Number' => 45],
            ['id' => 38, 'Number' => 46],
            ['id' => 39, 'Number' => 47],
            ['id' => 40, 'Number' => 48],
        ]);
    }
}