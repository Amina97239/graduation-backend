<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Subject;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_auto_enroll_is_idempotent()
    {
        $dept = Department::create(['name' => 'CS']);
        $student = User::factory()->create([
            'role' => 'student',
            'department_id' => $dept->id
        ]);
        $doctor = User::factory()->doctor()->create();
        $assistant = User::factory()->assistant()->create();

        $subject = Subject::create([
            'name' => 'Logic',
            'department_id' => $dept->id,
            'doctor_id' => $doctor->id,
            'assistant_id' => $assistant->id
        ]);

        $it = User::factory()->it()->create();

        // First call
        $response = $this->actingAs($it)->postJson("/api/it/students/{$student->id}/auto-enroll");
        $response->assertStatus(200);
        $this->assertEquals(1, Enrollment::count());

        // Second call
        $response = $this->actingAs($it)->postJson("/api/it/students/{$student->id}/auto-enroll");
        $response->assertStatus(200);
        $this->assertEquals(1, Enrollment::count()); // Still 1
    }
}
