<?php

namespace App\Policies;

use App\Models\Lecture;
use App\Models\User;

class LecturePolicy
{
    public function view(User $user, Lecture $lecture): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'doctor' && $lecture->subject->doctor_id === $user->id) return true;
        if ($user->role === 'student' && $lecture->subject->students()->where('users.id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'doctor' || $user->role === 'it';
    }

    public function update(User $user, Lecture $lecture): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $lecture->created_by_doctor_id === $user->id);
    }

    public function delete(User $user, Lecture $lecture): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $lecture->created_by_doctor_id === $user->id);
    }
}
