<?php

namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStudent() && $user->isApproved();
    }

    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->isStudent() && $enrollment->user_id === $user->id;
    }

    public function reapply(User $user, Enrollment $enrollment): bool
    {
        return $user->isStudent() && $user->isApproved() && $enrollment->user_id === $user->id;
    }
}
