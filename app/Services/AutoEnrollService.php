<?php

namespace App\Services;

use App\Models\User;
use App\Models\Subject;
use App\Models\Enrollment;

class AutoEnrollService
{
    public function enrollStudent(User $student)
    {
        if ($student->role !== 'student' || !$student->department_id) {
            return 0;
        }

        $subjects = Subject::where('department_id', $student->department_id)->get();
        $count = 0;

        foreach ($subjects as $subject) {
            $enrollment = Enrollment::firstOrCreate([
                'student_id' => $student->id,
                'subject_id' => $subject->id,
            ]);

            if ($enrollment->wasRecentlyCreated) {
                $count++;
            }
        }

        return $count;
    }

    public function enrollByDepartment($departmentId, $yearId = null, $batchId = null)
    {
        $query = User::where('role', 'student')->where('department_id', $departmentId);

        // Note: Students are not directly linked to batches/years in the ERD provided
        // (batches link to years and departments).
        // If the user meant students in a specific batch, we'd need a student_batch pivot or similar.
        // For now, I'll filter by department as primary, and year/batch if those attributes were on User.
        // Since they aren't on User, I'll stick to department for now but the signature allows expansion.

        $students = $query->get();
        $total = 0;
        foreach ($students as $student) {
            $total += $this->enrollStudent($student);
        }
        return $total;
    }
}
