<?php

namespace App\Policies;

use App\Models\User;

/**
 * Cases arrive through the public form and are kept, so nobody can
 * create or delete them in the panel.
 */
class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canHandleCases();
    }

    public function view(User $user): bool
    {
        return $user->canHandleCases();
    }

    public function update(User $user): bool
    {
        return $user->canHandleCases();
    }

    public function create(): bool
    {
        return false;
    }

    public function delete(): bool
    {
        return false;
    }

    public function deleteAny(): bool
    {
        return false;
    }
}
