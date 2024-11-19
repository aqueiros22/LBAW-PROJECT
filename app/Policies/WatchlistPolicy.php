<?php
namespace App\Policies;

use App\Models\Watchlist;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class WatchlistPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function create(User $user)
    {
        return true;
    }

    public function delete(User $user, Watchlist $watchlist)
    {
        return $user->id === $watchlist->user_id || $user->is_admin;
    }
}