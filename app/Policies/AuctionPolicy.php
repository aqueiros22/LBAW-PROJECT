<?php
namespace App\Policies;

use App\Models\Auction;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuctionPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function view(User $user, Auction $auction)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->is_admin;
    }

    public function update(User $user, Auction $auction)
    {
        return $user->id === $auction->user_id || $user->is_admin;
    }

    public function delete(User $user, Auction $auction)
    {
        return $user->id === $auction->user_id || $user->is_admin;
    }

}