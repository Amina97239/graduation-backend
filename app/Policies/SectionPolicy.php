<?php

namespace App\Policies;

use App\Models\Section;
use App\Models\User;

class SectionPolicy
{
    public function view(User $user, Section $section): bool
    {
        if ($user->role === 'it') return true;
        if ($user->role === 'assistant' && $section->subject->assistant_id === $user->id) return true;
        if ($user->role === 'student' && $section->subject->students()->where('users.id', $user->id)->exists()) return true;
        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'assistant' || $user->role === 'it';
    }

    public function update(User $user, Section $section): bool
    {
        return $user->role === 'it' || ($user->role === 'assistant' && $section->created_by_assistant_id === $user->id);
    }

    public function delete(User $user, Section $section): bool
    {
        return $user->role === 'it' || ($user->role === 'assistant' && $section->created_by_assistant_id === $user->id);
    }
}
