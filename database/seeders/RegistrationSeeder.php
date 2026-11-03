<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $patientIds = Patient::pluck('id');
        $doctorIds  = Doctor::pluck('id');

        if ($patientIds->isEmpty() || $doctorIds->isEmpty()) {
            return;
        }

        $statuses   = ['waiting', 'done', 'cancelled'];
        $complaints = ['Demam', 'Batuk pilek', 'Sakit kepala', 'Sakit gigi', 'Kontrol rutin', null];

        for ($i = 0; $i < 25; $i++) {
            Registration::create([
                'patient_id'        => $patientIds->random(),
                'doctor_id'         => $doctorIds->random(),
                'registration_date' => now()->subDays(rand(0, 30))->toDateString(),
                'complaint'         => $complaints[array_rand($complaints)],
                'status'            => $statuses[array_rand($statuses)],
            ]);
        }
    }
}