<?php

namespace App\Policies;

use App\Models\Form;
use App\Models\User;

class FormPolicy
{
    public function view(User $user, Form $form): bool
    {
        if ($user->hasRole('super-admin')) {
            return $form->isCentral();
        }

        if ($user->hasRole('school-admin')) {
            return $form->isCentral() || $form->school_id === $user->school_id;
        }

        return $user->branch_id !== null
            && $form->branches()->where('branches.id', $user->branch_id)->exists();
    }

    public function update(User $user, Form $form): bool
    {
        if ($user->hasRole('super-admin')) {
            return $form->isCentral();
        }

        return $user->hasRole('school-admin')
            && ! $form->isCentral()
            && $form->school_id === $user->school_id;
    }

    public function delete(User $user, Form $form): bool
    {
        return $this->update($user, $form);
    }

    public function inspect(User $user, Form $form): bool
    {
        return $user->hasRole('inspector')
            && $form->is_active
            && $user->branch_id !== null
            && $form->branches()->where('branches.id', $user->branch_id)->exists();
    }
}
