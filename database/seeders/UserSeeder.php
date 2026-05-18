<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'name' => 'Test',
                'email' => 'test123@mail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$8bB0Nn7CWxPvOP4X4sAKd.kbLT4CQFLVGzVSl1AEKcMH18wSWin2C',
                'remember_token' => null,
                'created_at' => '2026-03-18 12:01:47',
                'updated_at' => '2026-03-18 12:01:47',
                'role_id' => 2
            ],
            [
                'id' => 2,
                'name' => 'Djura',
                'email' => 'dndjuric73@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$cy7Ny7XU4UtdeQW4RlKKMO43VSfMYqr.zmQvQ85FQjSGsKkuXh0Pe',
                'remember_token' => null,
                'created_at' => '2026-03-18 12:06:09',
                'updated_at' => '2026-03-18 12:06:09',
                'role_id' => 1
            ],
            [
                'id' => 3,
                'name' => 'Test User',
                'email' => 'test@example.com',
                'email_verified_at' => '2026-03-30 15:23:18',
                'password' => '$2y$12$XTs7cW0fMrLBYMUHt8zVT.gd7bMg/kGsrT0GTH4lMI3hXus4CNH3u',
                'remember_token' => 'hiBXPfpNNH',
                'created_at' => '2026-03-30 15:23:19',
                'updated_at' => '2026-03-30 15:23:19',
                'role_id' => 2
            ],
            [
                'id' => 5,
                'name' => 'Pera',
                'email' => 'pera@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$rJSToSYNQzXB7bm.4eBsiOukG/yjDnF73UnSFcxzQqduJZs2TTol6',
                'remember_token' => null,
                'created_at' => '2026-04-01 10:32:20',
                'updated_at' => '2026-04-01 10:32:20',
                'role_id' => 2
            ],
            [
                'id' => 6,
                'name' => 'Djoka',
                'email' => 'djoka@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$NuKWxRw3XT5DUiNNJGl0lOwwLLXi5aHNlLYyWtSYqDkRdq5xbYXFS',
                'remember_token' => null,
                'created_at' => '2026-04-03 17:50:58',
                'updated_at' => '2026-04-03 17:50:58',
                'role_id' => 2
            ],
            [
                'id' => 7,
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$qIqkI9kxwpaBQ7ia3QASl.QjUvMjO6Mnpl1/4aMifJHMAAgkGOXju',
                'remember_token' => null,
                'created_at' => '2026-04-03 17:50:58',
                'updated_at' => '2026-04-03 17:50:58',
                'role_id' => 1
            ],
            [
                'id' => 8,
                'name' => 'User',
                'email' => 'user@gmail.com',
                'email_verified_at' => null,
                'password' => '$2y$12$qIqkI9kxwpaBQ7ia3QASl.QjUvMjO6Mnpl1/4aMifJHMAAgkGOXju',
                'remember_token' => null,
                'created_at' => '2026-04-03 17:50:58',
                'updated_at' => '2026-04-03 17:50:58',
                'role_id' => 2
            ],
             [
                'id' => 9,
                'name' => 'Admin',
                'email' => 'adminadmin@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'created_at' => '2026-04-03 17:50:58',
                'updated_at' => '2026-04-03 17:50:58',
                'role_id' => 1
            ],
             [
                'id' => 10,
                'name' => 'User',
                'email' => 'LukaUser@gmail.com',
                'email_verified_at' => null,
                'password' => Hash::make('ict123'),
                'remember_token' => null,
                'created_at' => '2026-04-03 17:50:58',
                'updated_at' => '2026-04-03 17:50:58',
                'role_id' => 2
            ],
        ]);
    }
}