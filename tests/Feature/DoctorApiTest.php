<?php

namespace Tests\Feature;

use App\Models\Poli;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_api_returns_json_list(): void
    {
        $this->getJson('/api/doctors')
            ->assertOk()
            ->assertJsonStructure(['data', 'links', 'meta']);
    }

    public function test_doctor_api_rejects_invalid_data(): void
    {
        $this->postJson('/api/doctors', [
            'doctor_code' => '',
            'name' => '',
            'specialization' => '',
            'poli_id' => 99999,
        ])->assertUnprocessable()
          ->assertJsonValidationErrors([
              'doctor_code', 'name', 'specialization', 'poli_id',
          ]);
    }

    public function test_doctor_api_stores_valid_doctor(): void
    {
        $poli = Poli::create([
            'code' => 'TST',
            'name' => 'Poli Testing',
            'is_active' => true,
        ]);

        $this->postJson('/api/doctors', [
            'doctor_code' => 'DRTEST01',
            'name' => 'Dokter Testing',
            'specialization' => 'Umum',
            'phone' => '081234567890',
            'poli_id' => $poli->id,
            'is_active' => true,
        ])->assertCreated()
          ->assertJsonPath('data.doctor_code', 'DRTEST01');

        $this->assertDatabaseHas('doctors', [
            'doctor_code' => 'DRTEST01',
            'name' => 'Dokter Testing',
        ]);
    }
}