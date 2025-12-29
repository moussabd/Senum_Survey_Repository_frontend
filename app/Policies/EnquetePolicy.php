<?php

namespace App\Policies;

use App\Models\Enquete;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EnquetePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAgent();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Enquete $enquete): bool
    {
        if($user->isAdmin()){
            return true;
        }

        return $user->isAgent() && $enquete->agent_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isAgent();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Enquete $enquete): bool
    {
        if($user->isAdmin()){
            return false;
        }
        if ($user->isAgent() && $user->id === $enquete->agent_id) {
           return $enquete->canBeSubmitted();
         }

         return false;
    }

    public function submit(User $user, Enquete $enquete): bool {
        return $user->isAgent() && $enquete->agent_id === $user->id && $enquete->canBeSubmitted();
    }

    public function validate(User $user, Enquete $enquete): bool {
        return $user->isAdmin() && $enquete->canBeValidated();
    }

    public function reject(User $user, Enquete $enquete): bool {
        return $user->isAdmin() && $enquete->canBeRejected();
    }
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Enquete $enquete): bool
    {
        if($user->isAdmin()){
            return true;
        }

        return $user->isAgent() && $enquete->agent_id === $user->id && $enquete->canBeDeleted();
    }

    public function export(User $user, Enquete $enquete): bool
    {
       return $user->isAdmin() || $enquete->isValidated();
    }

    public function viewHistory(User $user, Enquete $enquete): bool
    {
        return $user->isAdmin() || ($user->isAgent() && $enquete->agent_id === $user->id);
    }

    public function viewTrash(User $user): bool
    {
        return $user->isAdmin();
    }
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Enquete $enquete): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Enquete $enquete): bool
    {
        return false;
    }
}
