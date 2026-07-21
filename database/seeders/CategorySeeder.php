<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category_name' => 'Konsultasi Umum',
                'description'   => 'Layanan konsultasi dokter umum',
            ],
            [
                'category_name' => 'Spesialis',
                'description'   => 'Layanan dokter spesialis',
            ],
            [
                'category_name' => 'Pemeriksaan Lab',
                'description'   => 'Layanan pemeriksaan laboratorium',
            ],
        ];

        foreach ($categories as $category) {
            $exists = DB::table('categories')
                ->where('category_name', $category['category_name'])
                ->exists();

            if (!$exists) {
                DB::table('categories')->insert($category);
            }
        }
    }
}