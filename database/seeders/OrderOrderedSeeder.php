<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderOrderedSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders_ordered')->insert([
            ['id' => 18, 'sneaker_id' => 2, 'order_id' => 34, 'amount' => 1, 'size' => 44, 'updated_at' => '2026-04-03 18:48:18', 'created_at' => '2026-04-03 18:48:18'],
            ['id' => 19, 'sneaker_id' => 2, 'order_id' => 35, 'amount' => 1, 'size' => 41, 'updated_at' => '2026-04-03 18:53:53', 'created_at' => '2026-04-03 18:53:53'],
            ['id' => 20, 'sneaker_id' => 1, 'order_id' => 36, 'amount' => 1, 'size' => 40, 'updated_at' => '2026-04-04 03:32:00', 'created_at' => '2026-04-04 03:32:00'],
        ]);
    }
}