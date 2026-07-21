<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctors = [
            [
                'name'           => 'Dr. Andi Santoso',
                'email'          => 'andi.santoso@example.com',
                'specialization' => 'Dokter Umum',
                'phone'          => '081234567890',
                'bio'            => 'Berpengalaman 10 tahun di bidang kesehatan umum',
                'category_id'    => 1,
            ],
            [
                'name'           => 'Dr. Siti Rahayu',
                'email'          => 'siti.rahayu@example.com',
                'specialization' => 'Spesialis Jantung',
                'phone'          => '081234567891',
                'bio'            => 'Spesialis jantung dengan pengalaman 15 tahun',
                'category_id'    => 2,
            ],
            [
                'name'           => 'Dr. Budi Hartono',
                'email'          => 'budi.hartono@example.com',
                'specialization' => 'Dokter Umum',
                'phone'          => '081234567892',
                'bio'            => 'Berpengalaman 8 tahun di bidang kesehatan umum',
                'category_id'    => 1,
            ],
        ];

        foreach ($doctors as $doctor) {

            $userId = DB::table('users')->insertGetId([
                'name'       => $doctor['name'],
                'email'      => $doctor['email'],
                'password'   => Hash::make('password'),
                'role'       => 'dokter',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('doctors')->insert([
                'user_id'        => $userId,
                'name'           => $doctor['name'],
                'email'          => $doctor['email'],
                'specialization' => $doctor['specialization'],
                'phone'          => $doctor['phone'],
                'bio'            => $doctor['bio'],
                'category_id'    => $doctor['category_id'],
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }
}