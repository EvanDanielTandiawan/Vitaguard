<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = [
            [
                'name'       => 'Wahyu Cihuy',
                'email'      => 'wahyu@example.com',
                'phone'      => '081231231312',
                'birth_date' => '1990-01-15',
                'address'    => 'Jl. Merdeka No. 123, Surabaya',
            ],
            [
                'name'       => 'Beng Smith',
                'email'      => 'beng@example.com',
                'phone'      => '082387651492',
                'birth_date' => '1995-05-20',
                'address'    => 'Jl. Pahlawan No. 45, Surabaya',
            ],
            [
                'name'       => 'Budi Bitcoin',
                'email'      => 'budi@example.com',
                'phone'      => '081749912931',
                'birth_date' => '1988-11-30',
                'address'    => 'Jl. Diponegoro No. 78, Surabaya',
            ],
        ];

        foreach ($members as $member) {

            $userId = DB::table('users')->insertGetId([
                'name'       => $member['name'],
                'email'      => $member['email'],
                'password'   => Hash::make('password'),
                'role'       => 'member',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('members')->insert([
                'user_id'    => $userId,
                'name'       => $member['name'],
                'email'      => $member['email'],
                'phone'      => $member['phone'],
                'birth_date' => $member['birth_date'],
                'address'    => $member['address'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}