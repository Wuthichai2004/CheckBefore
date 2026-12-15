<?php

namespace App\Policies;

use App\Models\Inspection;
use App\Models\User;

class InspectionPolicy
{
    public function view(User $user, Inspection $inspection): bool
    {
        return match ($user->roleName()) {
            'super-admin' => true,
            'school-admin' => $inspection->school_id === $user->school_id,
            'branch-admin' => $inspection->branch_id === $user->branch_id,
            'inspector' => $inspection->user_id === $user->id,
            default => false,
        };
    }
}
