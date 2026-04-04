<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SneakerAttributeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sneaker_attributes')->insert([
            ['id' => 1, 'sneaker_id' => 1, 'attribute_id' => 4],
            ['id' => 3, 'sneaker_id' => 1, 'attribute_id' => 10],
            ['id' => 4, 'sneaker_id' => 1, 'attribute_id' => 14],
            ['id' => 5, 'sneaker_id' => 1, 'attribute_id' => 15],
            ['id' => 6, 'sneaker_id' => 1, 'attribute_id' => 20],
            ['id' => 7, 'sneaker_id' => 2, 'attribute_id' => 1],
            ['id' => 9, 'sneaker_id' => 2, 'attribute_id' => 10],
            ['id' => 10, 'sneaker_id' => 2, 'attribute_id' => 12],
            ['id' => 11, 'sneaker_id' => 2, 'attribute_id' => 15],
            ['id' => 12, 'sneaker_id' => 2, 'attribute_id' => 20],
            ['id' => 13, 'sneaker_id' => 3, 'attribute_id' => 4],
            ['id' => 15, 'sneaker_id' => 3, 'attribute_id' => 9],
            ['id' => 16, 'sneaker_id' => 3, 'attribute_id' => 14],
            ['id' => 17, 'sneaker_id' => 3, 'attribute_id' => 17],
            ['id' => 18, 'sneaker_id' => 3, 'attribute_id' => 19],
            ['id' => 19, 'sneaker_id' => 4, 'attribute_id' => 2],
            ['id' => 21, 'sneaker_id' => 4, 'attribute_id' => 9],
            ['id' => 22, 'sneaker_id' => 4, 'attribute_id' => 12],
            ['id' => 23, 'sneaker_id' => 4, 'attribute_id' => 17],
            ['id' => 24, 'sneaker_id' => 4, 'attribute_id' => 20],
            ['id' => 25, 'sneaker_id' => 5, 'attribute_id' => 3],
            ['id' => 27, 'sneaker_id' => 5, 'attribute_id' => 11],
            ['id' => 28, 'sneaker_id' => 5, 'attribute_id' => 14],
            ['id' => 29, 'sneaker_id' => 5, 'attribute_id' => 17],
            ['id' => 30, 'sneaker_id' => 5, 'attribute_id' => 19],
            ['id' => 31, 'sneaker_id' => 6, 'attribute_id' => 4],
            ['id' => 33, 'sneaker_id' => 6, 'attribute_id' => 11],
            ['id' => 34, 'sneaker_id' => 6, 'attribute_id' => 14],
            ['id' => 35, 'sneaker_id' => 6, 'attribute_id' => 18],
            ['id' => 36, 'sneaker_id' => 6, 'attribute_id' => 20],
            ['id' => 37, 'sneaker_id' => 7, 'attribute_id' => 2],
            ['id' => 39, 'sneaker_id' => 7, 'attribute_id' => 9],
            ['id' => 40, 'sneaker_id' => 7, 'attribute_id' => 14],
            ['id' => 41, 'sneaker_id' => 7, 'attribute_id' => 17],
            ['id' => 42, 'sneaker_id' => 7, 'attribute_id' => 20],
            ['id' => 43, 'sneaker_id' => 8, 'attribute_id' => 2],
            ['id' => 45, 'sneaker_id' => 8, 'attribute_id' => 9],
            ['id' => 46, 'sneaker_id' => 8, 'attribute_id' => 13],
            ['id' => 47, 'sneaker_id' => 8, 'attribute_id' => 17],
            ['id' => 48, 'sneaker_id' => 8, 'attribute_id' => 20],
            ['id' => 49, 'sneaker_id' => 16, 'attribute_id' => 1],
            ['id' => 50, 'sneaker_id' => 16, 'attribute_id' => 10],
            ['id' => 51, 'sneaker_id' => 16, 'attribute_id' => 14],
            ['id' => 52, 'sneaker_id' => 16, 'attribute_id' => 15],
            ['id' => 53, 'sneaker_id' => 16, 'attribute_id' => 20],
            ['id' => 54, 'sneaker_id' => 17, 'attribute_id' => 2],
            ['id' => 55, 'sneaker_id' => 17, 'attribute_id' => 9],
            ['id' => 56, 'sneaker_id' => 17, 'attribute_id' => 12],
            ['id' => 57, 'sneaker_id' => 17, 'attribute_id' => 17],
            ['id' => 58, 'sneaker_id' => 17, 'attribute_id' => 20],
            ['id' => 59, 'sneaker_id' => 18, 'attribute_id' => 1],
            ['id' => 60, 'sneaker_id' => 18, 'attribute_id' => 10],
            ['id' => 61, 'sneaker_id' => 18, 'attribute_id' => 14],
            ['id' => 62, 'sneaker_id' => 18, 'attribute_id' => 17],
            ['id' => 63, 'sneaker_id' => 18, 'attribute_id' => 19],
            ['id' => 64, 'sneaker_id' => 19, 'attribute_id' => 3],
            ['id' => 65, 'sneaker_id' => 19, 'attribute_id' => 9],
            ['id' => 66, 'sneaker_id' => 19, 'attribute_id' => 12],
            ['id' => 67, 'sneaker_id' => 19, 'attribute_id' => 17],
            ['id' => 68, 'sneaker_id' => 19, 'attribute_id' => 20],
        ]);
    }
}