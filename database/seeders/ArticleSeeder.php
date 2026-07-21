<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $admin = User::where('email', 'admin@gmail.com')->first();
        $dokter = User::where('email', 'dokter@gmail.com')->first();

        DB::table('articles')->insert([
            [
                'user_id'      => $admin->id,
                'title'        => 'Pentingnya Menjaga Kesehatan Jantung',
                'slug'         => 'pentingnya-menjaga-kesehatan-jantung',
                'content'      => '<p>Jantung adalah organ vital yang memompa darah ke seluruh tubuh. Menjaga pola makan dan olahraga teratur adalah kunci utama kesehatan jantung.</p>',
                'image'        => 'jantung-sehat.png',
                'status'       => 'published',
                'published_at' => $now->copy()->subDays(2),
                'created_at'   => $now->copy()->subDays(2),
                'updated_at'   => $now->copy()->subDays(2),
            ],
            [
                'user_id'      => $dokter->id,
                'title'        => 'Gejala Awal Demam Berdarah',
                'slug'         => 'gejala-awal-demam-berdarah',
                'content'      => '<p>Demam berdarah dengue (DBD) memiliki ciri khas demam tinggi mendadak yang bisa mencapai 40 derajat celcius. Kenali gejalanya sebelum terlambat.</p>',
                'image'        => 'ilustrasi-nyamuk.png',
                'status'       => 'draft',
                'published_at' => null,
                'created_at'   => $now->copy()->subDay(),
                'updated_at'   => $now->copy()->subDay(),
            ]
        ]);
    }
}