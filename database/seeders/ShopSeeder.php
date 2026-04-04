<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('shops')->insert([
            ['id' => 1, 'address' => 'Knez Mihailova 12, Beograd', 'starting_time' => '09:00', 'ending_time' => '22:00', 'image' => 'Store1.png', 'latitude' => 44.816600, 'longitude' => 20.460000],
            ['id' => 2, 'address' => 'Ušće Shopping Center, Beograd', 'starting_time' => '10:00', 'ending_time' => '22:00', 'image' => 'Store2.png', 'latitude' => 44.823500, 'longitude' => 20.433900],
            ['id' => 3, 'address' => 'Delta City, Beograd', 'starting_time' => '10:00', 'ending_time' => '22:00', 'image' => 'Store3.png', 'latitude' => 44.806900, 'longitude' => 20.384500],
            ['id' => 4, 'address' => 'Zmaj Jovina 5, Novi Sad', 'starting_time' => '09:00', 'ending_time' => '21:00', 'image' => 'Store4.png', 'latitude' => 45.255100, 'longitude' => 19.845200],
            ['id' => 5, 'address' => 'Promenada Mall, Novi Sad', 'starting_time' => '10:00', 'ending_time' => '22:00', 'image' => 'Store5.png', 'latitude' => 45.239600, 'longitude' => 19.824500],
        ]);
    }
}