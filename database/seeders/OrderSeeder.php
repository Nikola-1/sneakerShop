<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('orders')->insert([
            [
                'id' => 34,
                'address' => 'Grochanska 12',
                'location' => 'Beograd',
                'email' => 'dndjuric73@gmail.com',
                'totalPrice' => 13500,
                'user_id' => 6,
                'updated_at' => '2026-04-03 18:48:18',
                'created_at' => '2026-04-03 18:48:18',
            ],
            [
                'id' => 35,
                'address' => 'Grochanska 12',
                'location' => 'berlin',
                'email' => 'nikola.djuric.79.21@ict.edu.rs',
                'totalPrice' => 13500,
                'user_id' => 6,
                'updated_at' => '2026-04-03 18:53:53',
                'created_at' => '2026-04-03 18:53:53',
            ],
            [
                'id' => 36,
                'address' => 'Grochanska 12',
                'location' => 'nürnbeg',
                'email' => 'dndjuric73@gmail.com',
                'totalPrice' => 12000,
                'user_id' => 6,
                'updated_at' => '2026-04-04 03:32:00',
                'created_at' => '2026-04-04 03:32:00',
            ],
        ]);
    }
}