<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SneakerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('sneakers')->insert([
            ['id' => 1, 'Name' => 'Nike Air Max 270', 'image' => 'Sneaker3.png', 'brand_id' => 1, 'price_id' => 1, 'category_id' => 5],
            ['id' => 2, 'Name' => 'Adidas Ultraboost Light', 'image' => 'CrossTr2.png', 'brand_id' => 2, 'price_id' => 2, 'category_id' => 1],
            ['id' => 3, 'Name' => 'Puma RS-X', 'image' => 'CrossTr3.png', 'brand_id' => 3, 'price_id' => 3, 'category_id' => 2],
            ['id' => 4, 'Name' => 'New Balance 550', 'image' => 'Sneaker2.png', 'brand_id' => 4, 'price_id' => 4, 'category_id' => 3],
            ['id' => 5, 'Name' => 'Converse Chuck Taylor All Star', 'image' => 'ChuckTaylor3.png', 'brand_id' => 5, 'price_id' => 5, 'category_id' => 4],
            ['id' => 6, 'Name' => 'Converse Old Skool', 'image' => 'ChuckTaylor2.png', 'brand_id' => 5, 'price_id' => 6, 'category_id' => 1],
            ['id' => 7, 'Name' => 'Nike Dunk Low', 'image' => 'Sneaker4.png', 'brand_id' => 1, 'price_id' => 7, 'category_id' => 5],
            ['id' => 8, 'Name' => 'Converse Forum Low', 'image' => 'ChuckTaylor1.png', 'brand_id' => 5, 'price_id' => 8, 'category_id' => 6],
            ['id' => 16, 'Name' => 'Nike Air Zoom Pegasus', 'image' => 'pegasus.png', 'brand_id' => 1, 'price_id' => 15, 'category_id' => 1],
            ['id' => 17, 'Name' => 'Adidas Gazelle', 'image' => 'gazelle.png', 'brand_id' => 2, 'price_id' => 16, 'category_id' => 3],
            ['id' => 18, 'Name' => 'Puma Future Rider', 'image' => 'future-rider.png', 'brand_id' => 3, 'price_id' => 17, 'category_id' => 6],
            ['id' => 19, 'Name' => 'New Balance 327', 'image' => 'nb-327.png', 'brand_id' => 4, 'price_id' => 18, 'category_id' => 3],
        ]);
    }
}