<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConsultationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $member1 = DB::table('members')->where('email', 'wahyu@example.com')->first();
        $member2 = DB::table('members')->where('email', 'beng@example.com')->first();
        $member3 = DB::table('members')->where('email', 'budi@example.com')->first();

        $doctor1 = DB::table('doctors')->where('email', 'andi.santoso@example.com')->first();
        $doctor2 = DB::table('doctors')->where('email', 'siti.rahayu@example.com')->first();

        $consultations = [
            [
                'member_id'  => $member1->id,
                'doctor_id'  => $doctor1->id,
                'schedule'   => '2025-04-10 09:00:00',
                'status'     => 'confirmed',
                'notes'      => 'Keluhan demam dan batuk',
                'service_id' => 1,
            ],
            [
                'member_id'  => $member2->id,
                'doctor_id'  => $doctor2->id,
                'schedule'   => '2025-04-11 10:00:00',
                'status'     => 'pending',
                'notes'      => 'Kontrol rutin jantung',
                'service_id' => 3,
            ],
            [
                'member_id'  => $member3->id,
                'doctor_id'  => $doctor1->id,
                'schedule'   => '2025-04-12 14:00:00',
                'status'     => 'done',
                'notes'      => 'Pemeriksaan sudah selesai',
                'service_id' => 2,
            ],
        ];

        foreach ($consultations as $consultation) {
            $consultationId = DB::table('consultations')->insertGetId([
                'member_id'  => $consultation['member_id'],
                'doctor_id'  => $consultation['doctor_id'],
                'schedule'   => $consultation['schedule'],
                'status'     => $consultation['status'],
                'notes'      => $consultation['notes'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('consultation_service')->insert([
                'consultation_id' => $consultationId,
                'service_id'      => $consultation['service_id'],
            ]);
        }
    }
}