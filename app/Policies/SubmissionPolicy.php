<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    public function view(User $user, Submission $submission): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'doctor' && $submission->task->subject->doctor_id === $user->id) return true;
        if ($user->role === 'assistant' && $submission->task->subject->assistant_id === $user->id) return true;
        if ($user->role === 'student' && $submission->student_id === $user->id) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'student';
    }
}
