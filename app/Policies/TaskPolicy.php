<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'doctor' && $task->subject->doctor_id === $user->id) return true;
        if ($user->role === 'student' && $task->subject->students()->where('users.id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'doctor' || $user->role === 'it';
    }

    public function update(User $user, Task $task): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $task->subject->doctor_id === $user->id);
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->role === 'it' || ($user->role === 'doctor' && $task->subject->doctor_id === $user->id);
    }
}
