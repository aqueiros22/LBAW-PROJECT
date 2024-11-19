<?php
namespace App\Policies;

use App\Models\Report;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReportPolicy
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

    public function update(User $user, Report $report)
    {
        return $user->is_admin;
    }

    public function delete(User $user, Report $report)
    {
        return $user->is_admin;
    }
}