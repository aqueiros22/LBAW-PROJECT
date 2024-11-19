<?php
namespace App\Policies;

use App\Models\Image;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ImagePolicy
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

    public function update(User $user, Image $image)
    {
        return $user->is_admin;
    }

    public function delete(User $user, Image $image)
    {
        return $user->is_admin;
    }
}