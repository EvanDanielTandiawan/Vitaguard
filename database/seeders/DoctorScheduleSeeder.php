<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $doctorIds = DB::table('doctors')->pluck('id');

        foreach ($doctorIds as $doctorId) {
            foreach (range(1, 5) as $day) {
                DB::table('doctor_schedules')->insert([
                    'doctor_id'   => $doctorId,
                    'day_of_week' => $day,
                    'start_time'  => '08:00:00',
                    'end_time'    => '12:00:00',
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('doctor_schedules')->insert([
                    'doctor_id'   => $doctorId,
                    'day_of_week' => $day,
                    'start_time'  => '13:00:00',
                    'end_time'    => '16:00:00',
                    'is_active'   => true,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);
            }
        }
    }
}