<?php
namespace App\Policies;

use App\Models\AuctionBidUser;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuctionBidUserPolicy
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

    public function delete(User $user, AuctionBidUser $auctionBidUser)
    {
        return $user->id === $auctionBidUser->user_id || $user->is_admin;
    }
}