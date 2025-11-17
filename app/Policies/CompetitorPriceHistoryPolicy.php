<?php

namespace App\Policies;

use App\Models\CompetitorPriceHistory;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CompetitorPriceHistoryPolicy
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
    public function view(User $user, CompetitorPriceHistory $competitorPriceHistory): bool
    {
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
    public function update(User $user, CompetitorPriceHistory $competitorPriceHistory): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CompetitorPriceHistory $competitorPriceHistory): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, CompetitorPriceHistory $competitorPriceHistory): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, CompetitorPriceHistory $competitorPriceHistory): bool
    {
        return false;
    }
}
