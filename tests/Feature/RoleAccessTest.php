<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_access_it_routes()
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->getJson('/api/it/users');

        $response->assertStatus(403);
    }

    public function test_it_can_access_it_routes()
    {
        $it = User::factory()->create(['role' => 'it']);

        $response = $this->actingAs($it)->getJson('/api/it/users');

        $response->assertStatus(200);
    }
}
