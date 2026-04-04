<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\RoleSeeder;
use Database\Seeders\BrandSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\PriceSeeder;
use Database\Seeders\AttributeSeeder;
use Database\Seeders\SizeSeeder;
use Database\Seeders\ShopSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\SneakerSeeder;
use Database\Seeders\SneakerSizeSeeder;
use Database\Seeders\SneakerAttributeSeeder;
use Database\Seeders\OrderSeeder;
use Database\Seeders\OrderOrderedSeeder;
use Database\Seeders\MessageSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            BrandSeeder::class,
            CategorySeeder::class,
            PriceSeeder::class,
            AttributeSeeder::class,
            SizeSeeder::class,
            ShopSeeder::class,
            UserSeeder::class,
            SneakerSeeder::class,
            SneakerSizeSeeder::class,
            SneakerAttributeSeeder::class,
            OrderSeeder::class,
            OrderOrderedSeeder::class,
            MessageSeeder::class,
        ]);
    }
}