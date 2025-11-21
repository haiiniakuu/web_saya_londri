<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('123'),
                'id_level' => 1,
            ],
            [
                'name' => 'Operator',
                'email' => 'operator@gmail.com',
                'password' => Hash::make('1234'),
                'id_level' => 2,
            ],
            [
                'name' => 'Pemimpin',
                'email' => 'pemimpin@gmail.com',
                'password' => Hash::make('12345'),
                'id_level' => 3,
            ],
        ]);
    }
}
