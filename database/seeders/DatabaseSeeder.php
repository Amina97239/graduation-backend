<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\AcademicYear;
use App\Models\Batch;
use App\Models\Subject;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Department
        $department = Department::create(['name' => 'Computer Science']);

        // 2. Academic Year
        $year = AcademicYear::create(['name' => '2023-2024']);

        // 3. Batch
        $batch = Batch::create([
            'year_id' => $year->id,
            'department_id' => $department->id,
            'name' => 'Batch 1'
        ]);

        // 4. Users
        $it = User::create([
            'username' => 'admin_it',
            'email' => 'it@edu.com',
            'password' => Hash::make('password'),
            'role' => 'it',
        ]);

        $doctor = User::create([
            'username' => 'doctor_john',
            'email' => 'doctor@edu.com',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'department_id' => $department->id,
        ]);

        $assistant = User::create([
            'username' => 'assistant_sarah',
            'email' => 'assistant@edu.com',
            'password' => Hash::make('password'),
            'role' => 'assistant',
            'department_id' => $department->id,
        ]);

        $student = User::create([
            'username' => 'student_mark',
            'email' => 'student@edu.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'department_id' => $department->id,
            'section' => 'A1',
            'national_id' => '123456789',
        ]);

        // 5. Subject
        $subject = Subject::create([
            'name' => 'Data Structures',
            'department_id' => $department->id,
            'doctor_id' => $doctor->id,
            'assistant_id' => $assistant->id,
        ]);

        // 6. Enrollment
        Enrollment::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
    }
}
