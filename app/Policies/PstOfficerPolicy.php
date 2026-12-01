<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PstOfficer;
use Illuminate\Auth\Access\HandlesAuthorization;

class PstOfficerPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('view_any_pst::officer');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PstOfficer $pstOfficer): bool
    {
        if (! $user->can('view_pst::officer')) {
            return false;
        }

        if ($user->hasRole('petugas')) {
            return $pstOfficer->user_id === $user->id;
        }

        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        if ($user->hasRole('petugas')) {
            return false;
        }

        return $user->can('create_pst::officer');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PstOfficer $pstOfficer): bool
    {
        if (! $user->can('update_pst::officer')) {
            return false;
        }

        if ($user->hasRole('petugas')) {
            return $pstOfficer->user_id === $user->id;
        }

        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PstOfficer $pstOfficer): bool
    {
        if ($user->hasRole('petugas')) {
            return false;
        }

        return $user->can('delete_pst::officer');
    }

    /**
     * Determine whether the user can bulk delete.
     */
    public function deleteAny(User $user): bool
    {
        if ($user->hasRole('petugas')) {
            return false;
        }

        return $user->can('delete_any_pst::officer');
    }

    /**
     * Determine whether the user can permanently delete.
     */
    public function forceDelete(User $user, PstOfficer $pstOfficer): bool
    {
        return $user->can('force_delete_pst::officer');
    }

    /**
     * Determine whether the user can permanently bulk delete.
     */
    public function forceDeleteAny(User $user): bool
    {
        return $user->can('force_delete_any_pst::officer');
    }

    /**
     * Determine whether the user can restore.
     */
    public function restore(User $user, PstOfficer $pstOfficer): bool
    {
        return $user->can('restore_pst::officer');
    }

    /**
     * Determine whether the user can bulk restore.
     */
    public function restoreAny(User $user): bool
    {
        return $user->can('restore_any_pst::officer');
    }

    /**
     * Determine whether the user can replicate.
     */
    public function replicate(User $user, PstOfficer $pstOfficer): bool
    {
        return $user->can('replicate_pst::officer');
    }

    /**
     * Determine whether the user can reorder.
     */
    public function reorder(User $user): bool
    {
        return $user->can('reorder_pst::officer');
    }
}
