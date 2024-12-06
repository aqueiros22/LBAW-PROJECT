<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function blockUser($id)
    {
        // Ensure the admin has permission (add middleware as needed)
        $user = User::find($id);
        if ($user) {
            $user->is_blocked = true;
            $user->save();
        }
        
        return back()->with('status', 'User has been blocked');
    }

    public function unblockUser($id)
    {
        // Ensure the admin has permission (add middleware as needed)
        $user = User::find($id);
        if ($user) {
            $user->is_blocked = false;
            $user->save();
            $user->appeals()->delete();
        }

        return back()->with('status', 'User has been unblocked');
    }
}
