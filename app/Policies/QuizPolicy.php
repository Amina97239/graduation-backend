<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    public function view(User $user, Quiz $quiz): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'doctor' && $quiz->subject->doctor_id === $user->id) return true;
        if ($user->role === 'student' && $quiz->subject->students()->where('users.id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'doctor' || $user->role === 'it';
    }

    public function update(User $user, Quiz $quiz): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $quiz->subject->doctor_id === $user->id);
    }

    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $quiz->subject->doctor_id === $user->id);
    }
}
