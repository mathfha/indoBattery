<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Models\Warranty;

class WarrantyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isTeknisi();
    }

    public function view(User $user, Warranty $warranty): bool
    {
        return $user->isAdmin() || $user->isTeknisi();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isTeknisi();
    }

    public function update(User $user, Warranty $warranty): bool
    {
        return $user->isAdmin() || $user->isTeknisi();
    }

    public function delete(User $user, Warranty $warranty): bool
    {
        return $user->isAdmin();
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Warranty $warranty): bool
    {
        return $user->isAdmin();
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Warranty $warranty): bool
    {
        return $user->isAdmin();
    }

    public function restoreAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
