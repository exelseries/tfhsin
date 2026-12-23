<?php

namespace App\Policies;

use App\Models\User;

/**
 * Admin user management is restricted to super admins. Ghost admins have
 * full privileges but are invisible to everyone except other ghosts:
 * non-ghost users cannot view, update or delete a ghost record, even by
 * direct URL/ID.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isSuperAdmin() && $this->canSee($user, $model);
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isSuperAdmin() && $this->canSee($user, $model);
    }

    public function delete(User $user, User $model): bool
    {
        if (! $user->isSuperAdmin() || ! $this->canSee($user, $model)) {
            return false;
        }

        if ($user->is($model)) {
            return false;
        }

        // Never delete the last remaining super admin.
        if ($model->isSuperAdmin()
            && User::query()->where('is_super_admin', true)->count() <= 1) {
            return false;
        }

        return true;
    }

    public function deleteAny(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    private function canSee(User $user, User $model): bool
    {
        return ! $model->isGhost() || $user->isGhost();
    }
}
