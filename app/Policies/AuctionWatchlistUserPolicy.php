<?php
namespace App\Policies;

use App\Models\AuctionWatchlistUser;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuctionWatchlistUserPolicy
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

    public function delete(User $user, AuctionWatchlistUser $auctionWatchlistUser)
    {
        return $user->id === $auctionWatchlistUser->user_id || $user->is_admin;
    }
}