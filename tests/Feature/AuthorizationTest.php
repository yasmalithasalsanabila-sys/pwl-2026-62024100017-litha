<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_cannot_open_admin_doctor_management(): void
    {
        $user = User::factory()->create(['role' => 'doctor']);

        $this->actingAs($user)
            ->get('/dokter')
            ->assertForbidden();
    }
}