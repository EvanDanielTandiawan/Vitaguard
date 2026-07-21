<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $konsultasiUmum = DB::table('categories')
            ->where('category_name', 'Konsultasi Umum')
            ->first();

        $spesialis = DB::table('categories')
            ->where('category_name', 'Spesialis')
            ->first();

        $pemeriksaanLab = DB::table('categories')
            ->where('category_name', 'Pemeriksaan Lab')
            ->first();

        $services = [
            [
                'service_name' => 'Konsultasi Online',
                'description'  => 'Konsultasi via chat dengan dokter',
                'availability' => '08:00 - 20:00',
                'price'        => 50000,
                'category_id'  => $konsultasiUmum->id,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'service_name' => 'Konsultasi Tatap Muka',
                'description'  => 'Konsultasi langsung di klinik',
                'availability' => '10:00 - 19:00',
                'price'        => 150000,
                'category_id'  => $konsultasiUmum->id,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'service_name' => 'Konsultasi Spesialis Jantung',
                'description'  => 'Konsultasi dengan dokter spesialis jantung',
                'availability' => '08:00 - 15:00',
                'price'        => 300000,
                'category_id'  => $spesialis->id,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'service_name' => 'Cek Darah Lengkap',
                'description'  => 'Pemeriksaan darah lengkap di laboratorium',
                'availability' => '14:00 - 18:00',
                'price'        => 200000,
                'category_id'  => $pemeriksaanLab->id,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ];

        DB::table('services')->insert($services);
    }
}