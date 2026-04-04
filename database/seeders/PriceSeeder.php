<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prices')->insert([
            ['id' => 1, 'price' => 12000, 'old_price' => 14500, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 2, 'price' => 13500, 'old_price' => 15500, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 3, 'price' => 9800, 'old_price' => 12000, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 4, 'price' => 15000, 'old_price' => 17500, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 5, 'price' => 8900, 'old_price' => 9900, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 6, 'price' => 11200, 'old_price' => 12900, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 7, 'price' => 14300, 'old_price' => 16000, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 8, 'price' => 7600, 'old_price' => 8900, 'created_at' => '2026-03-18 15:48:34'],
            ['id' => 9, 'price' => 15800, 'old_price' => 17500, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 10, 'price' => 13200, 'old_price' => 14900, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 11, 'price' => 9900, 'old_price' => 11900, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 12, 'price' => 14500, 'old_price' => 16500, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 13, 'price' => 8700, 'old_price' => 9900, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 14, 'price' => 11200, 'old_price' => 13000, 'created_at' => '2026-04-02 14:57:42'],
            ['id' => 15, 'price' => 16200, 'old_price' => 18000, 'created_at' => '2026-04-02 15:00:59'],
            ['id' => 16, 'price' => 11900, 'old_price' => 13900, 'created_at' => '2026-04-02 15:00:59'],
            ['id' => 17, 'price' => 9800, 'old_price' => 11000, 'created_at' => '2026-04-02 15:00:59'],
            ['id' => 18, 'price' => 15400, 'old_price' => 17000, 'created_at' => '2026-04-02 15:00:59'],
        ]);
    }
}