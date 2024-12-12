<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\Auction;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function destroy($id)
{
    $user = User::findOrFail($id);

    // Check if the current user is the owner of the account or an admin
    if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized action.');
    }

    // Log out the user if they are deleting their own account
    if (auth()->id() === $user->id) {
        auth()->logout();
    }

    // Remove related data and delete the user
    DB::table('registered_user')->where('id_user', $id)->delete();
    $user->delete();

    // Redirect to appropriate page
    if (auth()->id() === $id) {
        return redirect()->route('login')->with('success', 'Your account has been deleted.');
    }

    return redirect()->route('auctions.index')->with('success', 'User deleted successfully.');
}

}