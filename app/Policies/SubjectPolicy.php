<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SubjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Subject $subject): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'doctor' && $subject->doctor_id === $user->id) return true;
        if ($user->role === 'assistant' && $subject->assistant_id === $user->id) return true;
        if ($user->role === 'student' && $subject->students()->where('users.id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'it';
    }

    public function update(User $user, Subject $subject): bool
    {
        return $user->role === 'it';
    }

    public function delete(User $user, Subject $subject): bool
    {
        return $user->role === 'it';
    }
}
