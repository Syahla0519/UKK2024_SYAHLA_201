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

    //
    public function run(): void
    {
        //

        $usersData = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'is_admin' => 1,
                'password' => bcrypt('password'),
            ],
            [
                'name' => 'petugas',
                'email' => 'petugas@gmail.com',
                'is_admin' => 2,
                'password' => bcrypt('petugasaya'),
            ],
            [
                'name' => 'User',
                'email' => 'user@gmail.com',
                'is_admin' => 0,
                'password' => bcrypt('12345678'),
            ],
            [
                'name' => 'pelanggan',
                'email' => 'pelanggan@gmail.com',
                'is_admin' => 3,
                'password' => bcrypt('12345678'),
            ]
        ];

        foreach ($usersData as $key => $val) {
            User::create($val);
    }
    }
}