<?php

namespace App\Policies;

use App\Models\ProductionTask;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductionTaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ProductionTask $task): bool
    {
        if (in_array($user->role, ['admin', 'global_manager'], true)) {
            return true;
        }

        if ($user->role === 'master') {
            return $task->site_id === $user->site_id
                && $task->master_id === $user->id;
        }

        if ($user->role === 'worker') {
            if ($task->worker_id === $user->id) {
                return true;
            }

            if ($task->team_id) {
                return $user->teams()
                    ->where('teams.id', $task->team_id)
                    ->exists();
            }

            return false;
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ProductionTask $task): bool
    {
        if (in_array($user->role, ['admin', 'global_manager'], true)) {
            return true;
        }

        if ($user->role === 'master') {
            return $task->site_id === $user->site_id
                && $task->master_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ProductionTask $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, ProductionTask $task): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, ProductionTask $task): bool
    {
        return false;
    }

    public function work(User $user, ProductionTask $task): bool
    {
        if ($user->role !== 'worker') {
            return false;
        }

        if ($task->worker_id === $user->id) {
            return true;
        }

        if ($task->team_id) {
            return $user->teams()
                ->where('teams.id', $task->team_id)
                ->exists();
        }

        return false;
    }

    public function comment(User $user, ProductionTask $task): bool
    {
        return $this->view($user, $task);
    }

    public function attach(User $user, ProductionTask $task): bool
    {
        return $this->work($user, $task);
    }
}
