<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
            'name' => 'ashita',
            'email' => 'ashita5@gmail.com',
            'password' => bcrypt(12345),
        ]);

         User::create([
            'name' => 'mega',
            'email' => 'mega@gmail.com',
            'password' => bcrypt(11111),
        ]);
    }
}
