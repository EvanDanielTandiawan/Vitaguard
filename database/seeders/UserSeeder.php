<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'name'       => 'Admin',
                'email'      => 'admin@gmail.com',
                'password'   => Hash::make('password'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Dokter Default',
                'email'      => 'dokter@gmail.com',
                'password'   => Hash::make('password'),
                'role'       => 'dokter',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $members = [];

        for ($i = 0; $i < 5; $i++) {
            $members[] = [
                'name'       => fake()->name(),
                'email'      => fake()->unique()->safeEmail(),
                'password'   => Hash::make('password'),
                'role'       => 'member',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('users')->insert($members);
    }
}