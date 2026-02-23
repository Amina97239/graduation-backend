<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Department;
use App\Models\Subject;
use App\Models\Task;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_submission_unique_constraint()
    {
        $dept = Department::create(['name' => 'CS']);
        $student = User::factory()->create(['role' => 'student', 'department_id' => $dept->id]);
        $doctor = User::factory()->doctor()->create();
        $assistant = User::factory()->assistant()->create();
        $subject = Subject::create(['name' => 'Logic', 'department_id' => $dept->id, 'doctor_id' => $doctor->id, 'assistant_id' => $assistant->id]);

        // Enroll student
        \App\Models\Enrollment::create(['student_id' => $student->id, 'subject_id' => $subject->id]);

        $task = Task::create(['subject_id' => $subject->id, 'title' => 'T1', 'deadline' => now()->addDay()]);

        // First submission
        $this->actingAs($student)->postJson("/api/student/tasks/{$task->id}/submit", ['file_url' => 'v1.pdf'])
            ->assertSuccessful();

        $this->assertEquals(1, Submission::count());

        // Second submission (should update, not create new)
        $this->actingAs($student)->postJson("/api/student/tasks/{$task->id}/submit", ['file_url' => 'v2.pdf'])
            ->assertSuccessful();

        $this->assertEquals(1, Submission::count());
        $this->assertEquals('v2.pdf', Submission::first()->file_url);
    }
}
