<?php
namespace App\Policies;

use App\Models\Item;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ItemPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user)
    {
        return true;
    }

    public function create(User $user)
    {
        return $user->is_admin;
    }

    public function update(User $user, Item $item)
    {
        return $user->is_admin;
    }

    public function delete(User $user, Item $item)
    {
        return $user->is_admin;
    }
}