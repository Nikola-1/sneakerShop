<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('messages')->insert([
            [
                'id' => 1,
                'message' => 'fdsdfsff',
                'user_id' => 6,
                'shop_id' => 1,
                'updated_at' => '2026-04-03 21:04:38',
                'created_at' => '2026-04-03 21:04:38',
            ],
        ]);
    }
}